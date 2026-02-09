<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class KnnAlgorithm
{
    private $k;
    private $weights;
    private $normalization;

    public function __construct($k = 5)
    {
        $this->k = $k;
        $this->weights = [
            'temperature_c' => 0.15,
            'humidity_percent' => 0.20,
            'wind_speed_kmh' => 0.10,
            'water_elevation_m' => 0.15,
            'topography_slope_percent' => 0.15,
            'month' => 0.25
        ];
    }

    /**
     * Calculate normalization ranges from training data
     */
    private function calculateNormalizationRanges($trainingData)
    {
        $ranges = [];
        $features = ['temperature_c', 'humidity_percent', 'wind_speed_kmh', 'water_elevation_m', 'topography_slope_percent'];
        
        foreach ($features as $feature) {
            $values = array_column($trainingData, $feature);
            if (!empty($values)) {
                $ranges[$feature] = [
                    'min' => min($values),
                    'max' => max($values)
                ];
            } else {
                $ranges[$feature] = ['min' => 0, 'max' => 1];
            }
        }
        
        return $ranges;
    }

    /**
     * Normalize a value between 0 and 1
     */
    private function normalize($value, $min, $max)
    {
        if ($max - $min == 0) return 0.5; // Return middle if all values same
        return ($value - $min) / ($max - $min);
    }

    /**
     * Calculate Euclidean distance with weighted features
     */
    private function calculateDistance($point1, $point2, $normalizationRanges)
    {
        $distance = 0;
        
        // Numeric features
        foreach (['temperature_c', 'humidity_percent', 'wind_speed_kmh', 'water_elevation_m', 'topography_slope_percent'] as $feature) {
            if (isset($point1[$feature], $point2[$feature], $normalizationRanges[$feature])) {
                $min = $normalizationRanges[$feature]['min'];
                $max = $normalizationRanges[$feature]['max'];
                
                $norm1 = $this->normalize($point1[$feature], $min, $max);
                $norm2 = $this->normalize($point2[$feature], $min, $max);
                
                $distance += $this->weights[$feature] * pow($norm1 - $norm2, 2);
            }
        }
        
        // Month similarity (cyclical feature)
        if (isset($point1['month_numeric']) && isset($point2['month_numeric'])) {
            $monthDiff = abs($point1['month_numeric'] - $point2['month_numeric']);
            $monthDistance = min($monthDiff, 12 - $monthDiff) / 6; // Normalize to 0-1
            $distance += $this->weights['month'] * pow($monthDistance, 2);
        }
        
        return sqrt($distance);
    }

    /**
     * Predict rainfall using KNN
     */
    public function predict($inputFeatures)
    {
        // Get training data based on location
        $query = RainfallData::select([
                'rainfall_mm',
                'temperature_c',
                'humidity_percent',
                'wind_speed_kmh',
                'water_elevation_m',
                'topography_slope_percent',
                'month',
                DB::raw('MONTH(record_date) as month_numeric')
            ]);
        
        // FIXED: Proper grouping of OR conditions
        if (isset($inputFeatures['location']) && !empty($inputFeatures['location'])) {
            $query->where(function($q) use ($inputFeatures) {
                $q->where('location_name', 'LIKE', '%' . $inputFeatures['location'] . '%')
                  ->orWhere('subdistrict', 'LIKE', '%' . $inputFeatures['location'] . '%');
            });
        }
        
        $trainingData = $query->get()->toArray();

        // If insufficient location-specific data, get all data
        if (count($trainingData) < $this->k) {
            $trainingData = RainfallData::select([
                    'rainfall_mm',
                    'temperature_c',
                    'humidity_percent',
                    'wind_speed_kmh',
                    'water_elevation_m',
                    'topography_slope_percent',
                    'month',
                    DB::raw('MONTH(record_date) as month_numeric')
                ])
                ->get()
                ->toArray();
        }

        if (empty($trainingData)) {
            return [
                'predicted_rainfall' => 0,
                'confidence_score' => 0,
                'nearest_neighbors' => [],
                'k_value' => $this->k,
                'training_samples' => 0,
                'error' => 'No training data available'
            ];
        }

        // Calculate normalization ranges from actual data
        $normalizationRanges = $this->calculateNormalizationRanges($trainingData);
        
        // Prepare input features
        $inputFeatures['month_numeric'] = isset($inputFeatures['month']) 
            ? date('n', strtotime($inputFeatures['month']))
            : date('n');

        // Calculate distances
        $distances = [];
        foreach ($trainingData as $index => $dataPoint) {
            $distance = $this->calculateDistance($inputFeatures, $dataPoint, $normalizationRanges);
            $distances[] = [
                'index' => $index,
                'distance' => $distance,
                'rainfall' => $dataPoint['rainfall_mm']
            ];
        }

        // Sort by distance
        usort($distances, function($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        // Get k nearest neighbors (but not more than available)
        $actualK = min($this->k, count($distances));
        $kNeighbors = array_slice($distances, 0, $actualK);
        
        // Calculate weighted average with inverse distance weighting
        $totalWeight = 0;
        $weightedRainfall = 0;
        
        foreach ($kNeighbors as $neighbor) {
            // Avoid division by zero
            $weight = $neighbor['distance'] > 0 ? 1 / $neighbor['distance'] : 1000;
            $totalWeight += $weight;
            $weightedRainfall += $weight * $neighbor['rainfall'];
        }

        $predictedRainfall = $totalWeight > 0 
            ? $weightedRainfall / $totalWeight 
            : array_sum(array_column($kNeighbors, 'rainfall')) / count($kNeighbors);

        // Calculate confidence score (higher is better)
        $avgDistance = count($kNeighbors) > 0 
            ? array_sum(array_column($kNeighbors, 'distance')) / count($kNeighbors)
            : 1;
        
        // Normalize confidence score to 0-100
        $confidenceScore = max(0, min(100, 100 * exp(-$avgDistance)));

        return [
            'predicted_rainfall' => round(max(0, $predictedRainfall), 2), // Rainfall can't be negative
            'confidence_score' => round($confidenceScore, 2),
            'nearest_neighbors' => $kNeighbors,
            'k_value' => $actualK,
            'training_samples' => count($trainingData)
        ];
    }

    /**
     * Predict flood risk based on rainfall and other factors
     */
    public function predictFloodRisk($rainfall, $features)
    {
        // Add small epsilon to avoid division by zero
        $epsilon = 0.001;
        
        // Risk calculation formula
        $baseRisk = min(100, ($rainfall / (200 + $epsilon)) * 100);
        
        // Adjust based on other factors
        $elevationFactor = isset($features['water_elevation_m']) && $features['water_elevation_m'] < 10 ? 20 : 0;
        $slopeFactor = isset($features['topography_slope_percent']) && $features['topography_slope_percent'] < 10 ? 15 : 0;
        $humidityFactor = isset($features['humidity_percent']) && $features['humidity_percent'] > 85 ? 10 : 0;
        
        $totalRisk = min(100, $baseRisk + $elevationFactor + $slopeFactor + $humidityFactor);
        
        return round($totalRisk, 2);
    }
}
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
        
        $this->normalization = [
            'temperature_c' => ['min' => 20, 'max' => 35],
            'humidity_percent' => ['min' => 60, 'max' => 95],
            'wind_speed_kmh' => ['min' => 5, 'max' => 25],
            'water_elevation_m' => ['min' => 5, 'max' => 20],
            'topography_slope_percent' => ['min' => 5, 'max' => 25]
        ];
    }

    /**
     * Normalize a value between 0 and 1
     */
    private function normalize($value, $min, $max)
    {
        if ($max - $min == 0) return 0;
        return ($value - $min) / ($max - $min);
    }

    /**
     * Calculate Euclidean distance with weighted features
     */
    private function calculateDistance($point1, $point2)
    {
        $distance = 0;
        
        // Numeric features
        foreach (['temperature_c', 'humidity_percent', 'wind_speed_kmh', 'water_elevation_m', 'topography_slope_percent'] as $feature) {
            if (isset($point1[$feature]) && isset($point2[$feature])) {
                $min = $this->normalization[$feature]['min'];
                $max = $this->normalization[$feature]['max'];
                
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
        // Get training data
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
            ->where('location_name', 'LIKE', '%' . $inputFeatures['location'] . '%')
            ->orWhere('subdistrict', 'LIKE', '%' . $inputFeatures['location'] . '%')
            ->get()
            ->toArray();

        if (count($trainingData) < $this->k) {
            // If insufficient data, get all data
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

        // Calculate distances
        $distances = [];
        $inputFeatures['month_numeric'] = date('n', strtotime($inputFeatures['month']));
        
        foreach ($trainingData as $index => $dataPoint) {
            $distance = $this->calculateDistance($inputFeatures, $dataPoint);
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

        // Get k nearest neighbors
        $kNeighbors = array_slice($distances, 0, $this->k);
        
        // Calculate weighted average
        $totalWeight = 0;
        $weightedRainfall = 0;
        
        foreach ($kNeighbors as $neighbor) {
            // Inverse distance weighting
            $weight = $neighbor['distance'] > 0 ? 1 / $neighbor['distance'] : 1;
            $totalWeight += $weight;
            $weightedRainfall += $weight * $neighbor['rainfall'];
        }

        $predictedRainfall = $totalWeight > 0 ? $weightedRainfall / $totalWeight : array_sum(array_column($kNeighbors, 'rainfall')) / count($kNeighbors);

        // Calculate confidence score
        $avgDistance = array_sum(array_column($kNeighbors, 'distance')) / count($kNeighbors);
        $confidenceScore = max(0, 100 - ($avgDistance * 50));

        return [
            'predicted_rainfall' => round($predictedRainfall, 2),
            'confidence_score' => round($confidenceScore, 2),
            'nearest_neighbors' => $kNeighbors,
            'k_value' => $this->k,
            'training_samples' => count($trainingData)
        ];
    }

    /**
     * Predict flood risk based on rainfall and other factors
     */
    public function predictFloodRisk($rainfall, $features)
    {
        // Risk calculation formula
        $baseRisk = ($rainfall / 200) * 100; // Normalize to 200mm max
        
        // Adjust based on other factors
        $elevationFactor = ($features['water_elevation_m'] < 10) ? 20 : 0;
        $slopeFactor = ($features['topography_slope_percent'] < 10) ? 15 : 0;
        $humidityFactor = ($features['humidity_percent'] > 85) ? 10 : 0;
        
        $totalRisk = min(100, $baseRisk + $elevationFactor + $slopeFactor + $humidityFactor);
        
        return round($totalRisk, 2);
    }
}
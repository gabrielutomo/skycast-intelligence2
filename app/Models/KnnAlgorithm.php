<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KnnAlgorithm
{
    private int $k;
    private array $weights;

    public function __construct(int $k = 5)
    {
        $this->k = max(1, $k);
        $this->weights = [
            'temperature_c' => 0.20,
            'humidity_percent' => 0.25,
            'wind_speed_kmh' => 0.15,
            'water_elevation_m' => 0.10,
            'topography_slope_percent' => 0.10,
            'month' => 0.20,
        ];
    }

    /**
     * Load real historical training samples from rainfall_data and weather_data (BMKG 2025).
     */
    private function loadTrainingData(?string $location = null): array
    {
        $samples = [];

        if (Schema::hasTable('rainfall_data')) {
            $query = RainfallData::select([
                'kecamatan',
                'tanggal',
                'curah_hujan',
                'suhu',
                'kelembaban',
                'kecepatan_angin',
                'elevasi',
                'kemiringan',
            ])
                ->whereNotNull('curah_hujan')
                ->whereNotNull('suhu')
                ->whereNotNull('kelembaban');

            if (!empty($location)) {
                $query->where('kecamatan', 'LIKE', '%' . $location . '%');
            }

            foreach ($query->get() as $row) {
                $samples[] = [
                    'rainfall_mm' => (float) $row->curah_hujan,
                    'temperature_c' => (float) $row->suhu,
                    'humidity_percent' => (float) $row->kelembaban,
                    'wind_speed_kmh' => (float) ($row->kecepatan_angin ?? 10.0),
                    'water_elevation_m' => $row->elevasi !== null ? (float) $row->elevasi : null,
                    'topography_slope_percent' => $row->kemiringan !== null ? (float) $row->kemiringan : null,
                    'month_numeric' => $row->tanggal ? Carbon::parse($row->tanggal)->month : (int) date('n'),
                    'date' => $row->tanggal ? Carbon::parse($row->tanggal)->format('Y-m-d') : null,
                    'source' => $row->kecamatan ?? 'Rainfall Dataset',
                ];
            }
        }

        // Include BMKG 2025 daily station observations (weather_data) for richer real historical coverage
        if (count($samples) < max($this->k * 3, 30) && Schema::hasTable('weather_data')) {
            $weatherRows = DB::table('weather_data')
                ->select(['date', 'tavg', 'temperature', 'rh_avg', 'humidity', 'rr', 'precipitation', 'ff_avg', 'station_name'])
                ->whereNotNull('date')
                ->get();

            foreach ($weatherRows as $row) {
                $temp = $row->tavg ?? $row->temperature;
                $humidity = $row->rh_avg ?? $row->humidity;
                if ($temp === null || $humidity === null) {
                    continue;
                }
                $rainfall = $row->rr ?? $row->precipitation ?? 0.0;
                $wind = $row->ff_avg !== null ? ((float) $row->ff_avg * 3.6) : 7.2;

                $samples[] = [
                    'rainfall_mm' => max(0.0, (float) $rainfall),
                    'temperature_c' => (float) $temp,
                    'humidity_percent' => (float) $humidity,
                    'wind_speed_kmh' => round($wind, 2),
                    'water_elevation_m' => null,
                    'topography_slope_percent' => null,
                    'month_numeric' => Carbon::parse($row->date)->month,
                    'date' => Carbon::parse($row->date)->format('Y-m-d'),
                    'source' => $row->station_name ?? 'BMKG Panjang 2025',
                ];
            }
        }

        return $samples;
    }

    /**
     * Calculate min/max normalization ranges from training data.
     */
    private function calculateNormalizationRanges(array $trainingData): array
    {
        $ranges = [];
        $features = ['temperature_c', 'humidity_percent', 'wind_speed_kmh', 'water_elevation_m', 'topography_slope_percent'];

        foreach ($features as $feature) {
            $values = array_values(array_filter(
                array_column($trainingData, $feature),
                fn ($v) => $v !== null
            ));

            if (!empty($values)) {
                $ranges[$feature] = [
                    'min' => min($values),
                    'max' => max($values),
                ];
            } else {
                $ranges[$feature] = ['min' => 0.0, 'max' => 1.0];
            }
        }

        return $ranges;
    }

    private function normalize(float $value, float $min, float $max): float
    {
        if ($max - $min == 0.0) {
            return 0.5;
        }
        return ($value - $min) / ($max - $min);
    }

    /**
     * Calculate weighted Euclidean distance between input point and training sample.
     */
    private function calculateDistance(array $point1, array $point2, array $normalizationRanges): float
    {
        $distance = 0.0;
        $totalActiveWeight = 0.0;

        foreach (['temperature_c', 'humidity_percent', 'wind_speed_kmh', 'water_elevation_m', 'topography_slope_percent'] as $feature) {
            if (isset($point1[$feature], $point2[$feature], $normalizationRanges[$feature])) {
                $min = $normalizationRanges[$feature]['min'];
                $max = $normalizationRanges[$feature]['max'];

                $norm1 = $this->normalize((float) $point1[$feature], $min, $max);
                $norm2 = $this->normalize((float) $point2[$feature], $min, $max);

                $distance += $this->weights[$feature] * pow($norm1 - $norm2, 2);
                $totalActiveWeight += $this->weights[$feature];
            }
        }

        if (isset($point1['month_numeric'], $point2['month_numeric'])) {
            $monthDiff = abs((int) $point1['month_numeric'] - (int) $point2['month_numeric']);
            $monthDistance = min($monthDiff, 12 - $monthDiff) / 6.0;
            $distance += $this->weights['month'] * pow($monthDistance, 2);
            $totalActiveWeight += $this->weights['month'];
        }

        if ($totalActiveWeight <= 0.0) {
            return 1.0;
        }

        return sqrt($distance / $totalActiveWeight);
    }

    /**
     * Predict rainfall using weighted KNN over historical dataset.
     */
    public function predict(array $inputFeatures): array
    {
        $location = $inputFeatures['location'] ?? null;
        $trainingData = $this->loadTrainingData($location);

        if (empty($trainingData) && !empty($location)) {
            $trainingData = $this->loadTrainingData(null);
        }

        if (empty($trainingData)) {
            return [
                'predicted_rainfall' => 0.0,
                'confidence_score' => 0.0,
                'avg_distance' => 1.0,
                'nearest_neighbors' => [],
                'k_value' => $this->k,
                'training_samples' => 0,
                'error' => 'No training data available',
            ];
        }

        $normalizationRanges = $this->calculateNormalizationRanges($trainingData);

        if (!isset($inputFeatures['month_numeric'])) {
            $inputFeatures['month_numeric'] = isset($inputFeatures['month'])
                ? (int) date('n', strtotime((string) $inputFeatures['month']))
                : (int) date('n');
        }

        $distances = [];
        foreach ($trainingData as $index => $dataPoint) {
            $distance = $this->calculateDistance($inputFeatures, $dataPoint, $normalizationRanges);
            $distances[] = [
                'index' => $index,
                'distance' => round($distance, 4),
                'rainfall' => round($dataPoint['rainfall_mm'], 2),
                'temperature' => round($dataPoint['temperature_c'], 1),
                'humidity' => round($dataPoint['humidity_percent'], 1),
                'temperature_c' => round($dataPoint['temperature_c'], 1),
                'humidity_percent' => round($dataPoint['humidity_percent'], 1),
                'wind_speed' => round($dataPoint['wind_speed_kmh'], 1),
                'date' => $dataPoint['date'],
                'source' => $dataPoint['source'],
            ];
        }

        usort($distances, fn ($a, $b) => $a['distance'] <=> $b['distance']);

        $actualK = min($this->k, count($distances));
        $kNeighbors = array_slice($distances, 0, $actualK);

        // Inverse-distance weighted average
        $totalWeight = 0.0;
        $weightedRainfall = 0.0;

        foreach ($kNeighbors as $neighbor) {
            $weight = 1.0 / max($neighbor['distance'], 0.001);
            $totalWeight += $weight;
            $weightedRainfall += $weight * $neighbor['rainfall'];
        }

        $predictedRainfall = $totalWeight > 0
            ? $weightedRainfall / $totalWeight
            : array_sum(array_column($kNeighbors, 'rainfall')) / $actualK;

        $avgDistance = array_sum(array_column($kNeighbors, 'distance')) / $actualK;
        $confidenceScore = max(0, min(100, 100 * exp(-$avgDistance * 1.5)));

        return [
            'predicted_rainfall' => round(max(0, $predictedRainfall), 2),
            'confidence_score' => round($confidenceScore, 1),
            'avg_distance' => round($avgDistance, 4),
            'nearest_neighbors' => $kNeighbors,
            'k_value' => $actualK,
            'training_samples' => count($trainingData),
        ];
    }

    /**
     * Predict flood risk based on predicted rainfall and environmental factors.
     */
    public function predictFloodRisk(float $rainfall, array $features): float
    {
        $baseRisk = min(100.0, ($rainfall / 150.0) * 100.0);

        $elevationFactor = isset($features['water_elevation_m']) && $features['water_elevation_m'] < 10 ? 20.0 : 0.0;
        $slopeFactor = isset($features['topography_slope_percent']) && $features['topography_slope_percent'] < 10 ? 15.0 : 0.0;
        $humidityFactor = isset($features['humidity_percent']) && $features['humidity_percent'] > 85 ? 10.0 : 0.0;

        $totalRisk = min(100.0, $baseRisk + $elevationFactor + $slopeFactor + $humidityFactor);

        return round($totalRisk, 1);
    }
}

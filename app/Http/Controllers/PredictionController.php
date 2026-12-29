<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\KnnAlgorithm;
use App\Models\Prediction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PredictionController extends Controller
{
    private const DEFAULT_DISTRICTS = [
        'Tanjung Karang Pusat', 'Tanjung Karang Barat', 'Tanjung Karang Timur',
        'Teluk Betung Utara', 'Teluk Betung Selatan', 'Teluk Betung Barat',
        'Teluk Betung Timur', 'Panjang', 'Kedaton', 'Sukarame', 'Sukabumi',
        'Kemiling', 'Rajabasa', 'Tanjung Senang', 'Labuhan Ratu', 'Langkapura',
        'Bumi Waras', 'Way Halim', 'Enggal', 'Kedamaian',
    ];

    public function showKnnPage()
    {
        $districts = self::DEFAULT_DISTRICTS;
        if (Schema::hasTable('kecamatans')) {
            $dbDistricts = Kecamatan::orderBy('name')->pluck('name')->toArray();
            if (!empty($dbDistricts)) {
                $districts = array_values(array_unique(array_merge($dbDistricts, self::DEFAULT_DISTRICTS)));
            }
        }

        $predictionResult = session('predictionResult');

        return view('layouts.predictions.knn', compact('districts', 'predictionResult'));
    }

    public function processKnn(Request $request)
    {
        $request->validate([
            'prediction_date' => 'required|date',
            'district' => 'required|string',
            'temperature' => 'nullable|numeric|min:15|max:45',
            'humidity' => 'nullable|numeric|min:20|max:100',
            'wind_speed' => 'nullable|numeric|min:0|max:100',
            'k_value' => 'nullable|integer|min:1|max:25',
        ]);

        try {
            $date = Carbon::parse($request->input('prediction_date'));
            $district = $request->input('district');
            $kValue = (int) ($request->input('k_value') ?: 5);

            // Derive climatological baseline from BMKG 2025 + district traits if user omits optional fields
            $baseline = $this->resolveInputBaseline($district, $date->month);

            $temperature = $request->filled('temperature')
                ? (float) $request->input('temperature')
                : $baseline['temperature_c'];
            $humidity = $request->filled('humidity')
                ? (float) $request->input('humidity')
                : $baseline['humidity_percent'];
            $windSpeed = $request->filled('wind_speed')
                ? (float) $request->input('wind_speed')
                : $baseline['wind_speed_kmh'];

            $inputFeatures = [
                'location' => $district,
                'temperature_c' => $temperature,
                'humidity_percent' => $humidity,
                'wind_speed_kmh' => $windSpeed,
                'month_numeric' => $date->month,
            ];

            $knn = new KnnAlgorithm($kValue);
            $knnOutput = $knn->predict($inputFeatures);

            if (!empty($knnOutput['error'])) {
                throw new \RuntimeException($knnOutput['error']);
            }

            $rainfall = (float) $knnOutput['predicted_rainfall'];
            $floodRisk = $knn->predictFloodRisk($rainfall, $inputFeatures);
            $weatherCondition = $this->determineWeatherCondition($rainfall, $temperature, $humidity);

            $predictionResult = [
                'prediction_date' => $date->format('Y-m-d'),
                'district' => $district,
                'rainfall_prediction' => $rainfall,
                'temperature' => round($temperature, 1),
                'humidity' => round($humidity, 1),
                'wind_speed' => round($windSpeed, 1),
                'weather_condition' => $weatherCondition,
                'feels_like' => round($temperature + ($humidity > 80 ? 2.0 : ($humidity > 70 ? 1.0 : 0.0)), 1),
                'avg_distance' => $knnOutput['avg_distance'],
                'k' => $knnOutput['k_value'],
                'k_value' => $knnOutput['k_value'],
                'confidence' => $knnOutput['confidence_score'],
                'training_samples' => $knnOutput['training_samples'],
                'training_data_count' => $knnOutput['training_samples'],
                'cloud_cover' => $this->estimateCloudCover($rainfall, $humidity),
                'flood_risk_level' => $floodRisk,
                'nearest_neighbors' => $knnOutput['nearest_neighbors'],
                'input_mode' => ($request->filled('temperature') || $request->filled('humidity'))
                    ? 'Manual + Historis BMKG 2025'
                    : 'Baseline Klimatologi BMKG 2025',
            ];

            $this->saveKnnPrediction($predictionResult, $inputFeatures);

            return redirect()->route('predictions.knn.index')
                ->with('success', 'Prediksi KNN berhasil dihitung dari ' . $knnOutput['training_samples'] . ' data historis!')
                ->with('predictionResult', $predictionResult);
        } catch (\Exception $e) {
            Log::error('KNN Process Error: ' . $e->getMessage());

            return redirect()->route('predictions.knn.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Resolve deterministic baseline features from historical BMKG 2025 data for the target month & district.
     */
    private function resolveInputBaseline(string $district, int $month): array
    {
        $avgTemp = 28.0;
        $avgHumidity = 80.0;
        $avgWind = 8.0;

        if (Schema::hasTable('weather_data')) {
            $monthStats = DB::table('weather_data')
                ->whereMonth('date', $month)
                ->selectRaw('AVG(COALESCE(tavg, temperature)) as avg_t, AVG(COALESCE(rh_avg, humidity)) as avg_h, AVG(ff_avg) as avg_w')
                ->first();

            if ($monthStats && $monthStats->avg_t !== null) {
                $avgTemp = (float) $monthStats->avg_t;
                $avgHumidity = (float) ($monthStats->avg_h ?? 80.0);
                $avgWind = $monthStats->avg_w !== null ? (float) $monthStats->avg_w * 3.6 : 8.0;
            }
        }

        // Apply deterministic geographic micro-climate adjustment by district
        $districtOffsets = [
            'Teluk Betung' => ['temp' => -0.4, 'humidity' => 3.0, 'wind' => 2.5],
            'Panjang' => ['temp' => 0.3, 'humidity' => 1.5, 'wind' => 4.0],
            'Bumi Waras' => ['temp' => 0.0, 'humidity' => 2.5, 'wind' => 2.0],
            'Rajabasa' => ['temp' => -0.6, 'humidity' => 3.5, 'wind' => 0.5],
            'Kemiling' => ['temp' => -0.8, 'humidity' => 3.0, 'wind' => 0.5],
            'Langkapura' => ['temp' => -0.7, 'humidity' => 2.5, 'wind' => 0.5],
            'Sukarame' => ['temp' => 0.2, 'humidity' => -1.5, 'wind' => 0.0],
            'Kedaton' => ['temp' => 0.4, 'humidity' => -1.5, 'wind' => 0.0],
            'Tanjung Karang' => ['temp' => 0.5, 'humidity' => -1.0, 'wind' => 0.5],
        ];

        foreach ($districtOffsets as $prefix => $offset) {
            if (stripos($district, $prefix) !== false) {
                $avgTemp += $offset['temp'];
                $avgHumidity = min(98.0, max(45.0, $avgHumidity + $offset['humidity']));
                $avgWind = max(1.0, $avgWind + $offset['wind']);
                break;
            }
        }

        return [
            'temperature_c' => round($avgTemp, 1),
            'humidity_percent' => round($avgHumidity, 1),
            'wind_speed_kmh' => round($avgWind, 1),
        ];
    }

    private function determineWeatherCondition(float $rainfall, float $temperature, float $humidity): string
    {
        if ($rainfall <= 0.5) {
            if ($temperature >= 31.5 && $humidity < 72) {
                return 'Cerah Panas';
            }
            if ($temperature <= 24.5 && $humidity > 85) {
                return 'Dingin Berkabut';
            }
            if ($humidity >= 78) {
                return 'Berawan';
            }
            return 'Cerah';
        }
        if ($rainfall <= 5.0) {
            return 'Hujan Ringan';
        }
        if ($rainfall <= 20.0) {
            return 'Hujan Sedang';
        }

        return 'Hujan Lebat';
    }

    private function estimateCloudCover(float $rainfall, float $humidity): int
    {
        if ($rainfall > 20) {
            return 95;
        }
        if ($rainfall > 5) {
            return 85;
        }
        if ($rainfall > 0.5) {
            return 70;
        }
        if ($humidity > 82) {
            return 65;
        }
        if ($humidity > 70) {
            return 45;
        }
        return 25;
    }

    private function saveKnnPrediction(array $predictionData, array $inputFeatures): ?Prediction
    {
        try {
            return Prediction::create([
                'user_id' => Auth::id(),
                'kecamatan' => $predictionData['district'],
                'prediction_date' => Carbon::parse($predictionData['prediction_date']),
                'predicted_rainfall' => $predictionData['rainfall_prediction'],
                'confidence_level' => $predictionData['confidence'],
                'algorithm_used' => 'K-Nearest Neighbors (KNN Euclidean Weighted)',
                'predicted_temperature' => $predictionData['temperature'],
                'predicted_humidity' => $predictionData['humidity'],
                'predicted_wind_speed' => $predictionData['wind_speed'],
                'predicted_wind_direction' => 'SE',
                'flood_risk_level' => $predictionData['flood_risk_level'],
                'weather_condition' => $predictionData['weather_condition'],
                'input_parameters' => $inputFeatures,
                'additional_data' => [
                    'k_value' => $predictionData['k'],
                    'avg_distance' => $predictionData['avg_distance'],
                    'training_samples' => $predictionData['training_samples'],
                    'input_mode' => $predictionData['input_mode'],
                    'nearest_neighbors' => array_slice($predictionData['nearest_neighbors'], 0, 5),
                    'generated_at' => now()->toDateTimeString(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan prediksi: ' . $e->getMessage());
            return null;
        }
    }
}

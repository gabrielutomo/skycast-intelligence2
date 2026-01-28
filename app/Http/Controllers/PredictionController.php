<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prediction;
use App\Models\WeatherData;
use Carbon\Carbon;

class PredictionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $kecamatans = [
            'Rajabasa', 'Teluk Betung Selatan', 'Kedamaian', 'Sukarame',
            'Sukabumi', 'Panjang', 'Teluk Betung Timur', 'Bumi Waras',
            'Tanjung Karang Timur', 'Tanjung Karang Barat', 'Kemiling',
            'Enggal', 'Teluk Betung Utara', 'Tanjung Karang Pusat'
        ];

        return view('predictions.index', compact('kecamatans'));
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'kecamatan' => 'required|string',
            'prediction_date' => 'required|date|after_or_equal:today',
            'days_ahead' => 'required|integer|min:1|max:30'
        ]);

        try {
            // Get latest weather data for the selected kecamatan
            $latestData = WeatherData::where('kecamatan', $request->kecamatan)
                ->latest('date_recorded')
                ->first();
            
            // Prepare input data
            $inputData = [
                'rainfall_mm' => $request->current_rainfall ?? ($latestData->rainfall_mm ?? 0),
                'temperature_c' => $request->current_temperature ?? ($latestData->temperature_c ?? 27),
                'humidity_percent' => $request->current_humidity ?? ($latestData->humidity_percent ?? 80),
                'wind_speed_kmh' => $request->current_wind_speed ?? ($latestData->wind_speed_kmh ?? 15),
            ];

            // Simple KNN-like prediction (simplified for demo)
            $prediction = $this->simpleKNNPrediction($inputData, $request->kecamatan);

            // Calculate predictions for multiple days
            $predictions = [];
            $predictionDate = Carbon::parse($request->prediction_date);
            
            for ($i = 0; $i < $request->days_ahead; $i++) {
                $currentDate = $predictionDate->copy()->addDays($i);
                
                // Add seasonal variation
                $seasonFactor = $this->getSeasonFactor($currentDate->month);
                $rainVariation = rand(-20, 20) * $seasonFactor;
                
                $dailyPrediction = [
                    'date' => $currentDate->format('Y-m-d'),
                    'rainfall' => max(0, $prediction['rainfall'] + $rainVariation),
                    'temperature' => max(20, $prediction['temperature'] + rand(-2, 2)),
                    'humidity' => max(50, min(100, $prediction['humidity'] + rand(-10, 10))),
                    'wind_speed' => max(0, $prediction['wind_speed'] + rand(-5, 5)),
                    'wind_direction' => $this->getRandomWindDirection(),
                    'flood_risk' => $this->calculateFloodRisk(
                        $prediction['rainfall'] + $rainVariation,
                        $inputData['humidity_percent'] + rand(-10, 10)
                    )
                ];
                
                $predictions[] = $dailyPrediction;
            }

            // Save to database
            $savedPrediction = Prediction::create([
                'user_id' => auth()->id(),
                'kecamatan' => $request->kecamatan,
                'prediction_date' => $predictionDate,
                'days_ahead' => $request->days_ahead,
                'predicted_rainfall' => $prediction['rainfall'],
                'predicted_temperature' => $prediction['temperature'],
                'predicted_humidity' => $prediction['humidity'],
                'predicted_wind_speed' => $prediction['wind_speed'],
                'predicted_wind_direction' => $prediction['wind_direction'],
                'flood_risk_level' => $prediction['flood_risk'],
                'additional_data' => json_encode([
                    'all_predictions' => $predictions,
                    'input_parameters' => $inputData,
                    'algorithm_used' => 'KNN (k=5) - Simplified'
                ])
            ]);

            return redirect()->route('predict.result', $savedPrediction->id)
                ->with('success', 'Prediksi berhasil dihitung!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function result($id)
    {
        $prediction = Prediction::with('user')->findOrFail($id);
        $allPredictions = json_decode($prediction->additional_data, true)['all_predictions'] ?? [];
        
        return view('predictions.result', compact('prediction', 'allPredictions'));
    }

    public function export($id)
    {
        $prediction = Prediction::findOrFail($id);
        $filename = 'prediksi-curah-hujan-' . $prediction->kecamatan . '-' . date('Y-m-d') . '.xlsx';
        
        // Untuk sementara, kita akan return CSV sederhana
        return $this->exportAsCsv($prediction, $filename);
    }

    private function simpleKNNPrediction(array $inputData, string $kecamatan)
    {
        // Get historical data for this kecamatan
        $historicalData = WeatherData::where('kecamatan', $kecamatan)
            ->orderBy('date_recorded', 'desc')
            ->limit(100)
            ->get();
        
        if ($historicalData->isEmpty()) {
            // Return default values if no historical data
            return [
                'rainfall' => rand(0, 100),
                'temperature' => rand(25, 32),
                'humidity' => rand(70, 95),
                'wind_speed' => rand(5, 25),
                'wind_direction' => $this->getRandomWindDirection(),
                'flood_risk' => rand(0, 100)
            ];
        }
        
        // Calculate average of historical data
        $avgRainfall = $historicalData->avg('rainfall_mm');
        $avgTemperature = $historicalData->avg('temperature_c');
        $avgHumidity = $historicalData->avg('humidity_percent');
        $avgWindSpeed = $historicalData->avg('wind_speed_kmh');
        
        // Apply input data weights (70% historical, 30% current input)
        return [
            'rainfall' => ($avgRainfall * 0.7) + ($inputData['rainfall_mm'] * 0.3),
            'temperature' => ($avgTemperature * 0.7) + ($inputData['temperature_c'] * 0.3),
            'humidity' => ($avgHumidity * 0.7) + ($inputData['humidity_percent'] * 0.3),
            'wind_speed' => ($avgWindSpeed * 0.7) + ($inputData['wind_speed_kmh'] * 0.3),
            'wind_direction' => $historicalData->first()->wind_direction ?? $this->getRandomWindDirection(),
            'flood_risk' => $this->calculateFloodRisk(
                ($avgRainfall * 0.7) + ($inputData['rainfall_mm'] * 0.3),
                ($avgHumidity * 0.7) + ($inputData['humidity_percent'] * 0.3)
            )
        ];
    }

    private function getRandomWindDirection(): string
    {
        $directions = ['Utara', 'Timur Laut', 'Timur', 'Tenggara', 
                      'Selatan', 'Barat Daya', 'Barat', 'Barat Laut'];
        return $directions[array_rand($directions)];
    }

    private function calculateFloodRisk($rainfall, $humidity): float
    {
        // Simple flood risk calculation
        $risk = ($rainfall * 0.7) + ($humidity * 0.3);
        
        if ($rainfall > 100) $risk += 20;
        if ($rainfall > 150) $risk += 30;
        if ($humidity > 90) $risk += 10;
        
        return min(100, max(0, $risk));
    }

    private function getSeasonFactor($month): float
    {
        // Rain season in Bandar Lampung: October - March
        $rainySeason = [10, 11, 12, 1, 2, 3];
        $drySeason = [4, 5, 6, 7, 8, 9];
        
        if (in_array($month, $rainySeason)) {
            return 1.5; // Increase rainfall during rainy season
        } elseif (in_array($month, $drySeason)) {
            return 0.5; // Decrease rainfall during dry season
        }
        
        return 1.0;
    }

    private function exportAsCsv($prediction, $filename)
    {
        $data = json_decode($prediction->additional_data, true);
        $predictions = $data['all_predictions'] ?? [];
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($predictions) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Header
            fputcsv($file, [
                'Tanggal', 'Curah Hujan (mm)', 'Suhu (°C)', 'Kelembapan (%)',
                'Kecepatan Angin (km/jam)', 'Arah Angin', 'Risiko Banjir (%)'
            ]);
            
            // Data
            foreach ($predictions as $pred) {
                fputcsv($file, [
                    $pred['date'],
                    number_format($pred['rainfall'], 2),
                    number_format($pred['temperature'], 1),
                    number_format($pred['humidity'], 1),
                    number_format($pred['wind_speed'], 1),
                    $pred['wind_direction'],
                    number_format($pred['flood_risk'], 1)
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
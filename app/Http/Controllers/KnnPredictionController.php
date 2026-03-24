<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\RainfallData;
use App\Models\FloodPredictionData;
use Illuminate\Support\Facades\Log; // Pakai Log dengan L besar

class KnnPredictionController extends Controller
{
    public function index(Request $request)
    {
        $predictionResult = $request->session()->get('prediction_result');
        $hourlyPredictions = $request->session()->get('hourly_predictions', []);
        
        // Ambil daftar kecamatan untuk dropdown
        $districts = RainfallData::select('kecamatan')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');
            
        return view('layouts.predictions.knn', [
            'predictionResult' => $predictionResult,
            'hourlyPredictions' => $hourlyPredictions,
            'districts' => $districts
        ]);
    }
    
    public function process(Request $request)
    {
        $request->validate([
            'prediction_date' => 'required|date',
            'kecamatan' => 'required|string',
            'temperature' => 'required|numeric|min:20|max:40',
            'humidity' => 'required|numeric|min:40|max:100',
            'wind_speed' => 'nullable|numeric|min:0|max:50',
        ]);
        
        try {
            $inputData = [
                'suhu' => floatval($request->input('temperature')),
                'kelembaban' => floatval($request->input('humidity')),
                'kecepatan_angin' => floatval($request->input('wind_speed', 10)),
                'kecamatan' => $request->input('kecamatan'),
            ];
            
            // ======================== PREDIKSI UTAMA (SIANG HARI - JAM 12:00) ========================
            $mainPrediction = $this->predictWeather($inputData, 12); // Prediksi jam 12:00
            
            // ======================== PREDIKSI PER JAM ========================
            $hourlyPredictions = $this->predictHourlyWeather($inputData);
            
            // ======================== HASIL PREDIKSI ========================
            $predictionResult = [
                'success' => true,
                'rainfall_mm' => $mainPrediction['rainfall_mm'],
                'weather_condition' => $mainPrediction['weather_condition'],
                'weather_icon' => $mainPrediction['weather_icon'],
                'confidence' => $mainPrediction['confidence'],
                'flood_risk' => $mainPrediction['flood_risk'],
                'date' => $request->input('prediction_date'),
                'kecamatan' => $inputData['kecamatan'],
                'temperature' => $inputData['suhu'],
                'humidity' => $inputData['kelembaban'],
                'wind_speed' => $inputData['kecepatan_angin'],
                'neighbors_used' => $mainPrediction['neighbors_used'],
                'training_samples' => $mainPrediction['training_samples'],
                'avg_training_rainfall' => $mainPrediction['avg_training_rainfall'],
                'advice' => $mainPrediction['advice']
            ];
            
            return redirect()->route('predictions.knn.index')
                ->with('prediction_result', $predictionResult)
                ->with('hourly_predictions', $hourlyPredictions);
                
        } catch (\Exception $e) {
            Log::error('KNN Prediction Error: ' . $e->getMessage());
            return back()->with('error', '❌ Error: ' . $e->getMessage());
        }
    }
    
    /**
     * PREDIKSI UTAMA UNTUK JAM TERTENTU
     */
    private function predictWeather($inputData, $hour = 12)
    {
        // Adjust input berdasarkan jam
        $adjustedData = $this->adjustForHour($inputData, $hour);
        
        // Data dari tabel rainfall_data
        $trainingData = RainfallData::select([
                'curah_hujan as rainfall',
                'suhu as temperature', 
                'kelembaban as humidity',
                'kecepatan_angin as wind_speed',
                'elevasi as elevation',
                'kemiringan as slope',
                'kecamatan'
            ])
            ->whereNotNull('curah_hujan')
            ->whereNotNull('suhu')
            ->whereNotNull('kelembaban');
        
        if (!empty($adjustedData['kecamatan']) && $adjustedData['kecamatan'] !== 'Semua') {
            $trainingData->where('kecamatan', $adjustedData['kecamatan']);
        }
        
        $trainingData = $trainingData->get()->toArray();
        
        if (count($trainingData) < 10) {
            $trainingData = RainfallData::select([
                    'curah_hujan as rainfall',
                    'suhu as temperature',
                    'kelembaban as humidity',
                    'kecepatan_angin as wind_speed',
                    'elevasi as elevation',
                    'kemiringan as slope',
                    'kecamatan'
                ])
                ->whereNotNull('curah_hujan')
                ->whereNotNull('suhu')
                ->whereNotNull('kelembaban')
                ->get()
                ->toArray();
        }
        
        if (empty($trainingData)) {
            throw new \Exception('Data training tidak tersedia!');
        }
        
        // ======================== KNN CALCULATION ========================
        $k = 7;
        $distances = [];
        
        $rainfalls = array_column($trainingData, 'rainfall');
        $avgRainfall = array_sum($rainfalls) / count($rainfalls);
        
        Log::info("Data Stats for hour {$hour} - Avg: {$avgRainfall}");
        
        foreach ($trainingData as $index => $data) {
            $tempDiff = ($adjustedData['suhu'] - $data['temperature']) / 10;
            $humiDiff = ($adjustedData['kelembaban'] - $data['humidity']) / 50;
            $windDiff = ($adjustedData['kecepatan_angin'] - ($data['wind_speed'] ?? 10)) / 20;
            
            $distance = sqrt(pow($tempDiff, 2) + pow($humiDiff, 2) + pow($windDiff, 2));
            
            $distances[] = [
                'index' => $index,
                'distance' => $distance,
                'rainfall' => $data['rainfall'],
                'temperature' => $data['temperature'],
                'humidity' => $data['humidity'],
                'kecamatan' => $data['kecamatan'] ?? 'Unknown'
            ];
        }
        
        usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);
        
        $actualK = min($k, count($distances));
        $neighbors = array_slice($distances, 0, $actualK);
        
        // Prediksi Curah Hujan
        $totalWeight = 0;
        $weightedRainfall = 0;
        
        foreach ($neighbors as $neighbor) {
            $weight = $neighbor['distance'] > 0 ? 1 / $neighbor['distance'] : 10;
            $totalWeight += $weight;
            $weightedRainfall += $weight * $neighbor['rainfall'];
        }
        
        $predictedRainfall = $totalWeight > 0 
            ? $weightedRainfall / $totalWeight 
            : array_sum(array_column($neighbors, 'rainfall')) / count($neighbors);
        
        // Adjust rainfall berdasarkan jam (hujan lebih mungkin di sore/malam)
        $predictedRainfall = $this->adjustRainfallByHour($predictedRainfall, $hour);
        
        // Klasifikasi Cuaca
        $weatherCondition = $this->classifyBMKGWeather($predictedRainfall, $avgRainfall);
        
        // Confidence
        $avgDistance = array_sum(array_column($neighbors, 'distance')) / count($neighbors);
        $confidence = $this->calculateConfidence($avgDistance);
        
        // Flood Risk
        $floodRisk = $this->predictFloodRisk($predictedRainfall, $adjustedData);
        
        return [
            'rainfall_mm' => round($predictedRainfall, 1),
            'weather_condition' => $weatherCondition,
            'weather_icon' => $this->getWeatherIcon($weatherCondition),
            'confidence' => $confidence,
            'flood_risk' => $floodRisk,
            'neighbors_used' => $actualK,
            'training_samples' => count($trainingData),
            'avg_training_rainfall' => round($avgRainfall, 1),
            'advice' => $this->getWeatherAdvice($weatherCondition, $predictedRainfall)
        ];
    }
    
    /**
     * PREDIKSI UNTUK SEMUA JAM
     */
    private function predictHourlyWeather($inputData)
    {
        $hours = [0, 3, 6, 9, 12, 15, 18, 21];
        $hourlyPredictions = [];
        
        foreach ($hours as $hour) {
            $prediction = $this->predictWeather($inputData, $hour);
            
            // Adjust suhu dan kelembaban untuk jam ini
            $adjustedTemp = $this->adjustTemperatureForHour($inputData['suhu'], $hour);
            $adjustedHumidity = $this->adjustHumidityForHour($inputData['kelembaban'], $hour);
            
            $hourlyPredictions[] = [
                'hour' => sprintf('%02d:00', $hour),
                'temperature' => round($adjustedTemp, 1),
                'humidity' => round($adjustedHumidity, 1),
                'rainfall_mm' => $prediction['rainfall_mm'],
                'weather_condition' => $prediction['weather_condition'],
                'weather_icon' => $prediction['weather_icon'],
                'flood_risk' => $prediction['flood_risk']['percentage'],
                'risk_level' => $prediction['flood_risk']['level']
            ];
        }
        
        return $hourlyPredictions;
    }
    
    /**
     * ADJUST DATA BERDASARKAN JAM
     */
    private function adjustForHour($inputData, $hour)
    {
        $adjusted = $inputData;
        
        // Pola suhu: Dingin malam, panas siang
        if ($hour >= 0 && $hour < 6) {
            $adjusted['suhu'] -= 3; // Dingin pagi
            $adjusted['kelembaban'] += 15; // Lebih lembab pagi
        } elseif ($hour >= 6 && $hour < 12) {
            $adjusted['suhu'] -= 1; // Sedikit lebih dingin
            $adjusted['kelembaban'] += 5;
        } elseif ($hour >= 12 && $hour < 15) {
            $adjusted['suhu'] += 2; // Panas siang
            $adjusted['kelembaban'] -= 10; // Kurang lembab
        } elseif ($hour >= 15 && $hour < 18) {
            $adjusted['suhu'] += 1;
            $adjusted['kelembaban'] -= 5;
        } else {
            $adjusted['suhu'] -= 2; // Dingin malam
            $adjusted['kelembaban'] += 10;
        }
        
        // Kecepatan angin biasanya lebih tinggi siang
        if ($hour >= 10 && $hour < 17) {
            $adjusted['kecepatan_angin'] += 5;
        }
        
        return $adjusted;
    }
    
    private function adjustTemperatureForHour($baseTemp, $hour)
    {
        // Pola suhu harian
        $adjustments = [
            0 => -4,   // 00:00 - dingin
            3 => -5,   // 03:00 - paling dingin
            6 => -3,   // 06:00 - masih dingin
            9 => 0,    // 09:00 - normal
            12 => 3,   // 12:00 - panas
            15 => 2,   // 15:00 - masih panas
            18 => -1,  // 18:00 - mulai dingin
            21 => -3   // 21:00 - dingin
        ];
        
        return $baseTemp + ($adjustments[$hour] ?? 0);
    }
    
    private function adjustHumidityForHour($baseHumidity, $hour)
    {
        // Pola kelembaban harian
        $adjustments = [
            0 => 15,   // 00:00 - lembab
            3 => 20,   // 03:00 - paling lembab
            6 => 10,   // 06:00 - lembab
            9 => 0,    // 09:00 - normal
            12 => -15, // 12:00 - kering
            15 => -10, // 15:00 - agak kering
            18 => 5,   // 18:00 - mulai lembab
            21 => 10   // 21:00 - lembab
        ];
        
        $adjusted = $baseHumidity + ($adjustments[$hour] ?? 0);
        return min(100, max(30, $adjusted)); // Batasi 30-100%
    }
    
    private function adjustRainfallByHour($rainfall, $hour)
    {
        // Pola kemungkinan hujan per jam
        // Hujan lebih mungkin terjadi sore/malam di Bandar Lampung
        $multipliers = [
            0 => 1.2,   // 00:00 - sering hujan
            3 => 1.3,   // 03:00 - sering hujan
            6 => 1.1,   // 06:00 - kadang hujan
            9 => 0.8,   // 09:00 - jarang hujan
            12 => 0.7,  // 12:00 - paling jarang
            15 => 0.9,  // 15:00 - mulai mungkin
            18 => 1.2,  // 18:00 - sering hujan
            21 => 1.3   // 21:00 - sering hujan
        ];
        
        $multiplier = $multipliers[$hour] ?? 1.0;
        return $rainfall * $multiplier;
    }
    
    /**
     * KLASIFIKASI KHUSUS UNTUK DATA BMKG YANG TINGGI
     */
    private function classifyBMKGWeather($rainfall, $avgTrainingRainfall)
    {
        // Threshold dinamis untuk data BMKG tinggi
        $baseThreshold = $avgTrainingRainfall * 0.3;
        
        if ($rainfall < $baseThreshold * 0.3) {
            return 'Cerah';
        } elseif ($rainfall < $baseThreshold * 0.6) {
            return 'Berawan';
        } elseif ($rainfall < $baseThreshold) {
            return 'Hujan Ringan';
        } elseif ($rainfall < $baseThreshold * 1.5) {
            return 'Hujan Sedang';
        } else {
            return 'Hujan Lebat';
        }
    }
    
    private function getWeatherIcon($condition)
    {
        $icons = [
            'Cerah' => '☀️',
            'Berawan' => '⛅',
            'Hujan Ringan' => '🌦️',
            'Hujan Sedang' => '🌧️',
            'Hujan Lebat' => '⛈️'
        ];
        
        return $icons[$condition] ?? '🌤️';
    }
    
    private function calculateConfidence($avgDistance)
    {
        if ($avgDistance < 0.1) return 95;
        if ($avgDistance < 0.3) return 85;
        if ($avgDistance < 0.5) return 75;
        if ($avgDistance < 0.8) return 65;
        if ($avgDistance < 1.0) return 55;
        return 45;
    }
    
    private function predictFloodRisk($rainfall, $inputData)
    {
        $baseRisk = ($rainfall / 200) * 100;
        
        if ($inputData['kelembaban'] > 85) {
            $baseRisk += 15;
        } elseif ($inputData['kelembaban'] > 75) {
            $baseRisk += 10;
        }
        
        $lowAreas = ['Teluk Betung', 'Panjang', 'Bumi Waras', 'Rajabasa'];
        if (in_array($inputData['kecamatan'], $lowAreas)) {
            $baseRisk += 20;
        }
        
        return [
            'percentage' => min(100, max(0, round($baseRisk, 1))),
            'level' => $this->getRiskLevel(min(100, $baseRisk))
        ];
    }
    
    private function getRiskLevel($risk)
    {
        if ($risk < 30) return 'Rendah';
        if ($risk < 60) return 'Sedang';
        if ($risk < 80) return 'Tinggi';
        return 'Sangat Tinggi';
    }
    
    private function getWeatherAdvice($condition, $rainfall)
    {
        $advice = [
            'Cerah' => "Cuaca cerah, sempurna untuk aktivitas luar ruangan. Gunakan tabir surya.",
            'Berawan' => "Berawan, tetap bawa payung untuk berjaga-jaga. Kondisi nyaman untuk outdoor.",
            'Hujan Ringan' => "Hujan ringan, siapkan payung atau jas hujan. Hati-hati jalan licin.",
            'Hujan Sedang' => "Hujan sedang, kurangi aktivitas luar ruangan. Waspada genangan air.",
            'Hujan Lebat' => "HUJAN LEBAT! Hindari daerah rawan banjir. Tunda perjalanan tidak penting."
        ];
        
        return $advice[$condition] ?? "Persiapkan diri untuk perubahan cuaca.";
    }

    public function reset()
    {
        session()->forget(['prediction_result', 'hourly_predictions']);
        return redirect()->route('predictions.knn.index');
    }
}
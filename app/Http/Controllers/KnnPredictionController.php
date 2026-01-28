<?php
// app/Http/Controllers/KnnPredictionController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KnnPredictionController extends Controller
{
    /**
     * Menampilkan halaman prediksi KNN
     */
    public function index(Request $request)
    {
        // Jika ada hasil dari form sebelumnya, tampilkan
        $predictionResult = $request->session()->get('prediction_result');
        
        return view('layouts.predictions.knn', [
            'predictionResult' => $predictionResult
        ]);
    }
    
    /**
     * Memproses prediksi KNN
     */
    public function process(Request $request)
    {
        // Validasi input
        $request->validate([
            'temperature' => 'required|numeric|between:-50,50',
            'humidity' => 'required|numeric|between:0,100',
            'pressure' => 'required|numeric|between:800,1100',
            'k' => 'required|integer|in:3,5,7,9'
        ]);
        
        // Ambil data input
        $inputData = [
            'temperature' => floatval($request->input('temperature')),
            'humidity' => floatval($request->input('humidity')),
            'pressure' => floatval($request->input('pressure')),
        ];
        
        $k = intval($request->input('k'));
        
        // Ambil data training
        $trainingData = $this->getTrainingData();
        
        // Hitung jarak Euclidean antara input dan semua data training
        $distances = [];
        foreach ($trainingData as $index => $data) {
            $distance = sqrt(
                pow($inputData['temperature'] - $data['temperature'], 2) +
                pow($inputData['humidity'] - $data['humidity'], 2) +
                pow($inputData['pressure'] - $data['pressure'], 2)
            );
            
            $distances[] = [
                'index' => $index,
                'distance' => $distance,
                'temperature' => $data['temperature'],
                'humidity' => $data['humidity'],
                'pressure' => $data['pressure'],
                'class' => $data['class']
            ];
        }
        
        // Urutkan berdasarkan jarak terdekat
        usort($distances, function($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });
        
        // Ambil K tetangga terdekat
        $neighbors = array_slice($distances, 0, $k);
        
        // Hitung frekuensi kelas dari tetangga terdekat
        $classCounts = [];
        foreach ($neighbors as $neighbor) {
            $class = $neighbor['class'];
            if (!isset($classCounts[$class])) {
                $classCounts[$class] = 0;
            }
            $classCounts[$class]++;
        }
        
        // Prediksi kelas dengan frekuensi tertinggi
        arsort($classCounts);
        $predictedClass = key($classCounts);
        
        // Hitung akurasi (persentase voting)
        $accuracy = reset($classCounts) / $k;
        
        // Siapkan hasil prediksi
        $predictionResult = [
            'predicted_class' => $predictedClass,
            'k' => $k,
            'accuracy' => $accuracy,
            'input' => $inputData,
            'neighbors' => $neighbors,
            'class_counts' => $classCounts
        ];
        
        // Simpan hasil ke session dan redirect
        return redirect()->route('predictions.knn.index')
            ->with('prediction_result', $predictionResult);
    }
    
    /**
     * Data training contoh untuk prediksi cuaca
     */
    private function getTrainingData()
    {
        return [
            ['temperature' => 30.0, 'humidity' => 50.0, 'pressure' => 1010.0, 'class' => 'Cerah'],
            ['temperature' => 28.5, 'humidity' => 60.0, 'pressure' => 1010.0, 'class' => 'Cerah'],
            ['temperature' => 32.0, 'humidity' => 45.0, 'pressure' => 1008.0, 'class' => 'Cerah'],
            ['temperature' => 29.0, 'humidity' => 55.0, 'pressure' => 1012.0, 'class' => 'Cerah'],
            ['temperature' => 31.0, 'humidity' => 48.0, 'pressure' => 1009.0, 'class' => 'Cerah'],
            
            ['temperature' => 25.0, 'humidity' => 70.0, 'pressure' => 1008.0, 'class' => 'Berawan'],
            ['temperature' => 24.0, 'humidity' => 75.0, 'pressure' => 1007.0, 'class' => 'Berawan'],
            ['temperature' => 26.0, 'humidity' => 68.0, 'pressure' => 1009.0, 'class' => 'Berawan'],
            ['temperature' => 23.0, 'humidity' => 80.0, 'pressure' => 1006.0, 'class' => 'Berawan'],
            ['temperature' => 22.0, 'humidity' => 85.0, 'pressure' => 1005.0, 'class' => 'Berawan'],
            
            ['temperature' => 20.0, 'humidity' => 90.0, 'pressure' => 1003.0, 'class' => 'Hujan'],
            ['temperature' => 18.0, 'humidity' => 95.0, 'pressure' => 1001.0, 'class' => 'Hujan'],
            ['temperature' => 19.0, 'humidity' => 92.0, 'pressure' => 1002.0, 'class' => 'Hujan'],
            ['temperature' => 21.0, 'humidity' => 88.0, 'pressure' => 1004.0, 'class' => 'Hujan'],
            ['temperature' => 17.0, 'humidity' => 98.0, 'pressure' => 1000.0, 'class' => 'Hujan'],
            
            // Data tambahan untuk variasi
            ['temperature' => 27.0, 'humidity' => 65.0, 'pressure' => 1010.0, 'class' => 'Cerah'],
            ['temperature' => 23.5, 'humidity' => 78.0, 'pressure' => 1007.0, 'class' => 'Berawan'],
            ['temperature' => 16.0, 'humidity' => 99.0, 'pressure' => 999.0, 'class' => 'Hujan'],
            ['temperature' => 33.0, 'humidity' => 40.0, 'pressure' => 1011.0, 'class' => 'Cerah'],
            ['temperature' => 15.0, 'humidity' => 100.0, 'pressure' => 998.0, 'class' => 'Hujan'],
        ];
    }
    
    /**
     * Reset form prediksi
     */
    public function reset()
    {
        return redirect()->route('predictions.knn.index');
    }
}
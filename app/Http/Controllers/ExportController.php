<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RainfallData;
use App\Models\Kecamatan;
use App\Models\Station;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RainfallExport;

class ExportController extends Controller
{
    public function exportRainfallPDF(Request $request)
    {
        try {
            // Ambil lokasi dari user session atau request
            $userLat = $request->input('user_lat', session('user_latitude', -5.397222));
            $userLng = $request->input('user_lng', session('user_longitude', 105.258056));
            $userArea = $this->getNearestKecamatan($userLat, $userLng);
            
            // Data aktual tahun lalu (fallback ke tahun data terakhir yang tersedia)
            $lastYear = $this->resolveReportYear(date('Y') - 1);
            $currentYear = $lastYear + 1;
            
            // Ambil data bulanan dengan format yang benar
            $monthlyData = $this->getMonthlyDataForReport($lastYear, $userArea);
            
            // Data prediksi KNN jika ada, jika tidak gunakan default
            $predictionData = $this->getKNNPredictionData();
            
            // Gabungkan data
            $reportData = [];
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            
            $totalActual = 0;
            $totalPredicted = 0;
            
            for ($i = 0; $i < 12; $i++) {
                $monthIndex = $i + 1;
                
                // Data aktual
                $actual = $monthlyData[$i]['total_rainfall'] ?? 0;
                $totalActual += $actual;
                
                // Data prediksi (prioritaskan dari KNN, jika tidak ada gunakan default)
                $predicted = $this->getPredictionValue($predictionData, $monthIndex, $actual, $userArea);
                $totalPredicted += $predicted;
                
                // Hitung persentase perubahan
                $changePercent = $actual > 0 ? round((($predicted - $actual) / $actual) * 100, 1) : 0;
                
                // Tentukan status
                $status = $this->getRainfallStatus($actual, $predicted);
                
                // Tentukan kategori risiko
                $riskCategory = $this->getRiskCategory($actual);
                
                $reportData[] = [
                    'month' => $months[$i],
                    'month_name' => $this->getMonthName($monthIndex),
                    'actual' => round($actual, 1),
                    'predicted' => round($predicted, 1),
                    'change_percent' => $changePercent,
                    'status' => $status,
                    'risk_category' => $riskCategory,
                    'month_index' => $monthIndex,
                    'rainy_days' => $monthlyData[$i]['rainy_days'] ?? 0
                ];
            }
            
            // Hitung rata-rata
            $avgActual = $totalActual / 12;
            $avgPredicted = $totalPredicted / 12;
            $avgChange = $totalActual > 0 ? (($totalPredicted - $totalActual) / $totalActual) * 100 : 0;
            
            // Data stasiun untuk laporan — beberapa setups tidak punya kolom `status`
            try {
                $stations = Station::take(5)->get();
            } catch (\Exception $e) {
                // fallback: query builder in case model has issues
                $stations = DB::table('stations')->limit(5)->get();
            }
            
            // Data kecamatan dengan curah hujan tertinggi
            $topKecamatans = $this->getTopKecamatans($lastYear);
            
            // Data untuk chart
            $chartData = [
                'labels' => $months,
                'actual' => array_column($reportData, 'actual'),
                'predicted' => array_column($reportData, 'predicted')
            ];
            
            // Load view untuk PDF
            $pdf = Pdf::loadView('exports.rainfall-report', [
                'reportData' => $reportData,
                'chartData' => $chartData,
                'lastYear' => $lastYear,
                'nextYear' => $currentYear + 1,
                'generatedDate' => Carbon::now()->format('d F Y H:i:s'),
                'title' => 'LAPORAN CURAH HUJAN BANDAR LAMPUNG',
                'totalActual' => round($totalActual, 1),
                'totalPredicted' => round($totalPredicted, 1),
                'avgActual' => round($avgActual, 1),
                'avgPredicted' => round($avgPredicted, 1),
                'avgChange' => round($avgChange, 1),
                'stations' => $stations,
                'topKecamatans' => $topKecamatans,
                'highestMonth' => $this->getHighestMonth($reportData),
                'lowestMonth' => $this->getLowestMonth($reportData),
                'userLocation' => [
                    'area' => $userArea,
                    'latitude' => $userLat,
                    'longitude' => $userLng,
                    'coordinates' => number_format($userLat, 6) . ', ' . number_format($userLng, 6)
                ]
            ]);
            
            // Konfigurasi PDF
            $pdf->setPaper('A4', 'landscape');
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'helvetica',
                'dpi' => 96,
                'margin_top' => 5,
                'margin_bottom' => 5,
                'margin_left' => 5,
                'margin_right' => 5,
                'isPhpEnabled' => true,
                'isJavascriptEnabled' => false,
                'enable_css_float' => true,
            ]);
            
            $filename = "SkyCast_Rainfall_Report_" . date('Y') . "_" . date('m_d') . "_" . str_replace(' ', '_', $userArea) . ".pdf";
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('PDF Export Error: ' . $e->getMessage());
            // If request expects JSON or it's an AJAX call, return JSON error
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Gagal generate PDF: ' . $e->getMessage()], 500);
            }
            // Otherwise return a plain 500 response so the browser tab shows the error
            return response('Gagal generate PDF: ' . $e->getMessage(), 500);
        }
    }
    
    public function exportRainfallExcel(Request $request)
    {
        try {
            // Ambil lokasi dari user session atau request
            $userLat = $request->input('user_lat', session('user_latitude', -5.397222));
            $userLng = $request->input('user_lng', session('user_longitude', 105.258056));
            $userArea = $this->getNearestKecamatan($userLat, $userLng);
            
            // Data untuk Excel
            $lastYear = $this->resolveReportYear(date('Y') - 1);
            $currentYear = $lastYear + 1;
            $monthlyData = $this->getMonthlyDataForReport($lastYear, $userArea);
            
            // Buat array data untuk Excel
            $excelData = [];
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            
            foreach ($months as $index => $month) {
                $monthIndex = $index + 1;
                $actual = $monthlyData[$index]['total_rainfall'] ?? 0;
                $predicted = $this->calculateDefaultPrediction($actual, $monthIndex, $userArea);
                $changePercent = $actual > 0 ? round((($predicted - $actual) / $actual) * 100, 1) : 0;
                
                $excelData[] = [
                    'Bulan' => $month,
                    'Data_Aktual_' . $lastYear . '_mm' => round($actual, 1),
                    'Prediksi_' . $currentYear . '_mm' => round($predicted, 1),
                    'Perubahan_Persen' => $changePercent . '%',
                    'Status' => $this->getRainfallStatus($actual, $predicted),
                    'Kategori_Risiko' => $this->getRiskCategory($actual),
                    'Hujan_Hari' => $monthlyData[$index]['rainy_days'] ?? 0
                ];
            }
            
            $filename = "SkyCast_Rainfall_Report_" . date('Y') . "_" . date('m_d') . "_" . str_replace(' ', '_', $userArea) . ".xlsx";
            
            // Jika menggunakan Laravel Excel
            if (class_exists('Maatwebsite\Excel\Facades\Excel')) {
                return Excel::download(new RainfallExport($excelData, $userArea, $userLat, $userLng), $filename);
            } else {
                // Fallback: download CSV jika Excel tidak tersedia
                return $this->downloadCSV($excelData, $userArea, $filename);
            }
            
        } catch (\Exception $e) {
            Log::error('Excel Export Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal export Excel: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function exportStationDataPDF(Request $request)
    {
        try {
            $userLat = $request->input('user_lat', session('user_latitude', -5.397222));
            $userLng = $request->input('user_lng', session('user_longitude', 105.258056));
            $userArea = $this->getNearestKecamatan($userLat, $userLng);
            
            try {
                $stations = Station::all();
            } catch (\Exception $e) {
                $stations = DB::table('stations')->get();
            }
            $latestRainfall = RainfallData::latest('created_at')->take(10)->get();
            
            $pdf = Pdf::loadView('exports.station-report', [
                'stations' => $stations,
                'latestRainfall' => $latestRainfall,
                'generatedDate' => Carbon::now()->format('d F Y H:i:s'),
                'title' => 'LAPORAN DATA STASIUN CUACA',
                'userLocation' => [
                    'area' => $userArea,
                    'latitude' => $userLat,
                    'longitude' => $userLng,
                    'coordinates' => number_format($userLat, 6) . ', ' . number_format($userLng, 6)
                ]
            ]);
            
            $pdf->setPaper('A4', 'portrait');
            $pdf->setOptions([
                'margin_top' => 10,
                'margin_bottom' => 10,
                'margin_left' => 10,
                'margin_right' => 10,
            ]);
            
            $filename = "Station_Report_" . date('Y_m_d') . "_" . str_replace(' ', '_', $userArea) . ".pdf";
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('Station PDF Export Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal generate laporan stasiun');
        }
    }
    
    // ============ HELPER METHODS ============

    private function resolveReportYear(int $preferredYear): int
    {
        if (RainfallData::whereYear('tanggal', $preferredYear)->exists()) {
            return $preferredYear;
        }
        $latestDate = RainfallData::max('tanggal');
        return $latestDate ? (int) Carbon::parse($latestDate)->year : $preferredYear;
    }
    
    private function getMonthlyDataForReport($year, $area = null)
    {
        $monthlyData = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();
            
            // PERBAIKAN: Gunakan 'tanggal' bukan 'date'
            $query = RainfallData::whereBetween('tanggal', [$startDate, $endDate]);
            
            // Jika ada area spesifik, filter berdasarkan kecamatan
            if ($area && $area != 'Bandar Lampung') {
                // PERBAIKAN: Tabel rainfall_data punya kolom 'kecamatan' (string)
                $query->where('kecamatan', 'like', '%' . $area . '%');
            }
            
            // PERBAIKAN: Gunakan 'curah_hujan' bukan 'rainfall'
            $data = $query->select(
                    DB::raw('SUM(curah_hujan) as total_rainfall'),
                    DB::raw('AVG(curah_hujan) as avg_rainfall'),
                    DB::raw('COUNT(CASE WHEN curah_hujan > 0 THEN 1 END) as rainy_days'),
                    DB::raw('MAX(curah_hujan) as max_rainfall'),
                    DB::raw('MIN(curah_hujan) as min_rainfall')
                )
                ->first();
            
            $monthlyData[] = [
                'month' => $month,
                'total_rainfall' => $data->total_rainfall ?? 0,
                'avg_rainfall' => $data->avg_rainfall ?? 0,
                'rainy_days' => $data->rainy_days ?? 0,
                'max_rainfall' => $data->max_rainfall ?? 0,
                'min_rainfall' => $data->min_rainfall ?? 0
            ];
        }
        
        return $monthlyData;
    }
    
    private function getKNNPredictionData()
    {
        try {
            // Coba ambil data prediksi dari tabel predictions
            $predictions = DB::table('predictions')
                ->whereYear('prediction_date', date('Y') + 1)
                ->get()
                ->groupBy(function($item) {
                    return Carbon::parse($item->prediction_date)->month;
                });
            
            return $predictions;
        } catch (\Exception $e) {
            return collect([]);
        }
    }
    
    private function getPredictionValue($predictionData, $month, $actual, $area = null)
    {
        // Jika ada data prediksi KNN, gunakan itu
        if ($predictionData->has($month)) {
            $monthPredictions = $predictionData->get($month);
            return $monthPredictions->avg('predicted_rainfall');
        }
        
        // Jika tidak ada, gunakan perhitungan default berdasarkan musim dan area
        return $this->calculateDefaultPrediction($actual, $month, $area);
    }
    
    private function calculateDefaultPrediction($actual, $month, $area = null)
    {
        $multiplier = 1.0;
        
        // Adjust berdasarkan area
        if (str_contains($area, 'Rajabasa') || str_contains($area, 'Teluk Betung')) {
            $multiplier = 1.15; // Area dengan curah hujan tinggi
        } elseif (str_contains($area, 'Panjang')) {
            $multiplier = 0.9; // Area pantai lebih sedikit hujan
        }
        
        // Musim hujan: Oktober-Maret
        if ($month >= 10 || $month <= 3) {
            return $actual * 1.07 * $multiplier; // Naik 7% untuk musim hujan
        }
        // Musim kemarau: April-September
        return $actual * 1.04 * $multiplier; // Naik 4% untuk musim kemarau
    }
    
    private function getRainfallStatus($actual, $predicted)
    {
        $difference = $predicted - $actual;
        $percentage = ($actual > 0) ? ($difference / $actual) * 100 : 0;
        
        if ($percentage > 15) return 'Tinggi';
        if ($percentage > 5) return 'Normal';
        if ($percentage > -5) return 'Stabil';
        return 'Rendah';
    }
    
    private function getRiskCategory($rainfall)
    {
        if ($rainfall > 200) return 'Sangat Tinggi';
        if ($rainfall > 150) return 'Tinggi';
        if ($rainfall > 100) return 'Sedang';
        if ($rainfall > 50) return 'Rendah';
        return 'Sangat Rendah';
    }
    
    private function getMonthName($monthIndex)
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $months[$monthIndex] ?? '';
    }
    
    private function getHighestMonth($reportData)
    {
        if (empty($reportData)) return ['month' => '-', 'value' => 0];
        
        $highest = max(array_column($reportData, 'actual'));
        $monthIndex = array_search($highest, array_column($reportData, 'actual'));
        return [
            'month' => $reportData[$monthIndex]['month'] ?? '-',
            'value' => $highest
        ];
    }
    
    private function getLowestMonth($reportData)
    {
        if (empty($reportData)) return ['month' => '-', 'value' => 0];
        
        $lowest = min(array_column($reportData, 'actual'));
        $monthIndex = array_search($lowest, array_column($reportData, 'actual'));
        return [
            'month' => $reportData[$monthIndex]['month'] ?? '-',
            'value' => $lowest
        ];
    }
    
    private function getNearestKecamatan($lat, $lng)
    {
        try {
            $kecamatans = [
                'Rajabasa' => ['lat' => -5.36275, 'lng' => 105.22970],
                'Teluk Betung' => ['lat' => -5.45000, 'lng' => 105.26667],
                'Sukarame' => ['lat' => -5.40631, 'lng' => 105.25345],
                'Panjang' => ['lat' => -5.47791, 'lng' => 105.28803],
                'Kedamaian' => ['lat' => -5.43291, 'lng' => 105.27265],
                'Sukabumi' => ['lat' => -5.40273, 'lng' => 105.28375],
                'Bumi Waras' => ['lat' => -5.43487, 'lng' => 105.26758],
                'Tanjung Karang' => ['lat' => -5.41667, 'lng' => 105.25833],
                'Kemiling' => ['lat' => -5.38722, 'lng' => 105.21389],
                'Way Halim' => ['lat' => -5.38472, 'lng' => 105.29028],
                'Labuhan Ratu' => ['lat' => -5.36389, 'lng' => 105.28056],
                'Langkapura' => ['lat' => -5.36139, 'lng' => 105.24111],
                'Enggal' => ['lat' => -5.41417, 'lng' => 105.26639],
                'Kedaton' => ['lat' => -5.39944, 'lng' => 105.24444],
                'Tanjung Senang' => ['lat' => -5.39167, 'lng' => 105.27500],
                'Tanjung Karang Barat' => ['lat' => -5.42444, 'lng' => 105.24222],
                'Tanjung Karang Pusat' => ['lat' => -5.41667, 'lng' => 105.25833],
                'Tanjung Karang Timur' => ['lat' => -5.41028, 'lng' => 105.27500],
                'Teluk Betung Barat' => ['lat' => -5.45500, 'lng' => 105.25111],
                'Teluk Betung Selatan' => ['lat' => -5.45000, 'lng' => 105.26667],
                'Teluk Betung Timur' => ['lat' => -5.44500, 'lng' => 105.28222],
                'Teluk Betung Utara' => ['lat' => -5.44000, 'lng' => 105.25556],
                'Bandar Lampung' => ['lat' => -5.39722, 'lng' => 105.25806]
            ];
            
            $nearest = 'Bandar Lampung';
            $minDistance = PHP_FLOAT_MAX;
            
            foreach ($kecamatans as $name => $coords) {
                $distance = sqrt(pow($lat - $coords['lat'], 2) + pow($lng - $coords['lng'], 2));
                if ($distance < $minDistance) {
                    $minDistance = $distance;
                    $nearest = $name;
                }
            }
            
            return $nearest;
            
        } catch (\Exception $e) {
            return 'Bandar Lampung';
        }
    }
    
    private function getTopKecamatans($year)
    {
        try {
            // PERBAIKAN: Query langsung ke rainfall_data karena tidak ada relasi
            $data = DB::table('rainfall_data')
                ->select(
                    'kecamatan',
                    DB::raw('SUM(curah_hujan) as total_rainfall'),
                    DB::raw('AVG(curah_hujan) as avg_rainfall'),
                    DB::raw('COUNT(*) as data_count')
                )
                ->whereYear('tanggal', $year)
                ->groupBy('kecamatan')
                ->orderByDesc('total_rainfall')
                ->take(5)
                ->get();
            
            return $data->map(function($item) {
                return [
                    'name' => $item->kecamatan,
                    'total_rainfall' => $item->total_rainfall,
                    'avg_rainfall' => $item->avg_rainfall
                ];
            })->toArray();
            
        } catch (\Exception $e) {
            return [];
        }
    }
    
    private function downloadCSV($data, $userArea, $filename)
    {
        $csvFileName = str_replace('.xlsx', '.csv', $filename);
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
        ];
        
        $callback = function() use ($data, $userArea) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['LAPORAN CURAH HUJAN BANDAR LAMPUNG']);
            fputcsv($file, ['Lokasi User:', $userArea]);
            fputcsv($file, ['Dibuat pada:', Carbon::now()->format('d F Y H:i:s')]);
            fputcsv($file, []);
            
            // Header tabel
            fputcsv($file, array_keys($data[0]));
            
            // Data
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    // ============ EXISTING METHODS ============
    
    public function prediction($id)
    {
        // Existing method
    }
    
    public function batchPredictions()
    {
        // Existing method
    }
    
    public function historicalData()
    {
        // Existing method
    }
    
    public function report($type)
    {
        // Existing method
    }
    
    public function excelPrediction($id)
    {
        // Existing method
    }
    
    public function excelHistorical()
    {
        // Existing method
    }
    
    public function excelFloodRisk()
    {
        // Existing method
    }
}
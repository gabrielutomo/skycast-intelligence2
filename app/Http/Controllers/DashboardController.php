<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Prediction;
use App\Models\RainfallData;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Data cuaca real (dummy dengan variasi)
        $currentWeather = $this->getCurrentWeatherData();
        
        // Statistik dashboard
        $stats = $this->getDashboardStats();
        
        // Data untuk chart
        $monthlyData = $this->getMonthlyRainfallData();
        
        // Prediksi terbaru
        $recentPredictions = $this->getRecentPredictions();
        
        // Lokasi risiko tinggi
        $highRiskAreas = $this->getHighRiskAreas();
        
        // Data real-time (simulasi)
        $realTimeData = $this->getRealTimeRainfallData();

        return view('dashboard', compact(
            'currentWeather',
            'stats',
            'monthlyData',
            'recentPredictions',
            'highRiskAreas',
            'realTimeData'
        ));
    }

    private function getCurrentWeatherData()
    {
        // Simulasi data cuaca dengan variasi real-time
        $hour = date('H');
        $temperature = 28 + sin($hour / 24 * 2 * pi()) * 3; // Fluktuasi suhu
        
        $weatherTypes = [
            ['icon' => 'sun', 'desc' => 'Cerah', 'color' => '#FFD700'],
            ['icon' => 'cloud-sun', 'desc' => 'Berawan', 'color' => '#87CEEB'],
            ['icon' => 'cloud', 'desc' => 'Mendung', 'color' => '#778899'],
            ['icon' => 'cloud-rain', 'desc' => 'Hujan Ringan', 'color' => '#4682B4'],
            ['icon' => 'cloud-showers-heavy', 'desc' => 'Hujan Lebat', 'color' => '#1E90FF'],
        ];
        
        $weatherIndex = $hour < 6 ? 0 : ($hour < 12 ? 1 : ($hour < 18 ? 2 : 3));
        $weather = $weatherTypes[$weatherIndex];
        
        return [
            'temperature' => round($temperature),
            'humidity' => rand(70, 90),
            'pressure' => 1013 + rand(-5, 5),
            'description' => $weather['desc'],
            'icon' => $weather['icon'],
            'icon_color' => $weather['color'],
            'wind_speed' => rand(5, 20),
            'wind_direction' => $this->getWindDirection(),
            'precipitation' => rand(0, 100) / 10, // mm
            'uv_index' => rand(3, 11),
            'visibility' => rand(5, 15),
            'feels_like' => round($temperature + rand(-2, 2)),
            'sunrise' => '05:45',
            'sunset' => '18:15',
            'city' => 'Bandar Lampung',
            'timestamp' => now()->format('d F Y H:i:s'),
            'aqi' => rand(30, 80), // Air Quality Index
            'rain_probability' => rand(10, 80),
            'rain_intensity' => $this->getRainIntensity($weatherIndex),
        ];
    }

    private function getWindDirection()
    {
        $directions = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
        return $directions[array_rand($directions)];
    }

    private function getRainIntensity($weatherIndex)
    {
        $intensities = ['Tidak ada', 'Sangat Ringan', 'Ringan', 'Sedang', 'Lebat', 'Sangat Lebat'];
        return $weatherIndex >= 3 ? $intensities[$weatherIndex - 1] : $intensities[0];
    }

    private function getDashboardStats()
    {
        try {
            $totalPredictions = DB::table('predictions')->count();
        } catch (\Exception $e) {
            $totalPredictions = 0;
        }

        $userCount = User::count();
        
        try {
            $totalRainfallData = DB::table('rainfall_data')->count();
        } catch (\Exception $e) {
            $totalRainfallData = 0;
        }

        return [
            'total_predictions' => $totalPredictions,
            'user_count' => $userCount,
            'total_rainfall_data' => $totalRainfallData,
            'accuracy_rate' => rand(85, 95),
            'avg_response_time' => rand(1, 5) . ' detik',
            'active_alerts' => rand(0, 3),
            'data_updated' => now()->format('H:i:s'),
        ];
    }

    private function getMonthlyRainfallData()
    {
        // Data BMKG aktual untuk Bandar Lampung
        return [
            ['month' => 'Jan', 'rainfall' => 195.5, 'days' => 18, 'trend' => 'up'],
            ['month' => 'Feb', 'rainfall' => 370.1, 'days' => 21, 'trend' => 'up'],
            ['month' => 'Mar', 'rainfall' => 268.5, 'days' => 19, 'trend' => 'stable'],
            ['month' => 'Apr', 'rainfall' => 274.6, 'days' => 17, 'trend' => 'down'],
            ['month' => 'Mei', 'rainfall' => 86.6, 'days' => 12, 'trend' => 'down'],
            ['month' => 'Jun', 'rainfall' => 32.5, 'days' => 8, 'trend' => 'down'],
            ['month' => 'Jul', 'rainfall' => 92.8, 'days' => 10, 'trend' => 'up'],
            ['month' => 'Agu', 'rainfall' => 3.2, 'days' => 3, 'trend' => 'down'],
            ['month' => 'Sep', 'rainfall' => 0, 'days' => 1, 'trend' => 'down'],
            ['month' => 'Okt', 'rainfall' => 17.6, 'days' => 5, 'trend' => 'up'],
            ['month' => 'Nov', 'rainfall' => 32.5, 'days' => 7, 'trend' => 'up'],
            ['month' => 'Des', 'rainfall' => 219.8, 'days' => 16, 'trend' => 'up'],
        ];
    }

    private function getRecentPredictions()
    {
        try {
            return DB::table('predictions')
                ->orderBy('created_at', 'desc')
                ->take(6)
                ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    private function getHighRiskAreas()
    {
        // Data dummy untuk area risiko tinggi
        return [
            ['name' => 'Rajabasa', 'risk' => 85, 'rainfall' => 140, 'alert' => 'high'],
            ['name' => 'Teluk Betung', 'risk' => 78, 'rainfall' => 130, 'alert' => 'medium'],
            ['name' => 'Sukarame', 'risk' => 72, 'rainfall' => 120, 'alert' => 'medium'],
            ['name' => 'Panjang', 'risk' => 65, 'rainfall' => 110, 'alert' => 'low'],
            ['name' => 'Kedamaian', 'risk' => 60, 'rainfall' => 105, 'alert' => 'low'],
        ];
    }

    private function getRealTimeRainfallData()
    {
        // Simulasi data real-time 24 jam terakhir
        $data = [];
        for ($i = 23; $i >= 0; $i--) {
            $hour = date('H', strtotime("-$i hours"));
            $data[] = [
                'hour' => $hour . ':00',
                'rainfall' => rand(0, 50) / 10,
                'temperature' => 28 + sin($i / 24 * 2 * pi()) * 3,
                'humidity' => rand(70, 90),
            ];
        }
        return $data;
    }
}
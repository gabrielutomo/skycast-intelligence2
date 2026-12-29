<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Prediction;
use App\Models\RainfallData;
use App\Models\Station;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // FLAG KHUSUS: Jika ini adalah request untuk download, skip lokasi
        $isDownloadRequest = $request->has('_download') ||
                             str_contains($request->header('User-Agent', ''), 'wkhtmltopdf') ||
                             str_contains($request->header('User-Agent', ''), 'dompdf');

        if ($isDownloadRequest) {
            // Untuk download, gunakan lokasi default tanpa session
            $userLocation = [
                'latitude' => -5.397222,
                'longitude' => 105.258056,
                'area' => 'Bandar Lampung',
                'coordinates' => '-5.397222, 105.258056',
                'is_detected' => false,
                'source' => 'download_mode'
            ];
        } else {
            // Normal request, dapatkan lokasi pengguna
            $userLocation = $this->getUserLocation($request);
        }

        $stats = Cache::remember('dashboard_stats', 300, function () {
            return $this->getDashboardStats();
        });

        // Gunakan data cuaca berdasarkan lokasi pengguna
        $currentWeather = $this->getCurrentWeatherData($userLocation);

        // Use last year's actual data (fallback to latest year in database if unavailable)
        $lastYear = $this->resolveReportYear(date('Y') - 1);
        $monthlyData = Cache::remember('monthly_rainfall_' . $lastYear, 3600, function () use ($lastYear) {
            return $this->getMonthlyRainfallData($lastYear);
        });

        // Build server-side predicted totals (use total_rainfall for charts)
        $predictedMonthly = [];
        foreach ($monthlyData as $i => $m) {
            $monthIndex = $i + 1;
            $actual = $m['total_rainfall'] ?? ($m['rainfall'] ?? 0);
            $predictedMonthly[] = round($this->calculateDefaultPrediction($actual, $monthIndex, $userLocation['area'] ?? null), 1);
        }

        $recentPredictions = $this->getRecentPredictions();
        $highRiskAreas = $this->getHighRiskAreas();
        $realTimeData = $this->getRealTimeRainfallData($userLocation);
        $weatherStations = $this->getWeatherStationsStatus();
        $kecamatanData = $this->getKecamatanData();
        $userArea = $userLocation['area'] ?? 'Bandar Lampung';

        // Format koordinat untuk ditampilkan
        $userCoordinates = [
            'lat' => number_format($userLocation['latitude'], 6),
            'lng' => number_format($userLocation['longitude'], 6),
            'formatted' => number_format($userLocation['latitude'], 6) . ', ' .
                          number_format($userLocation['longitude'], 6)
        ];

        $nextYear = $lastYear + 1;

        return view('dashboard', compact(
            'currentWeather',
            'stats',
            'monthlyData',
            'predictedMonthly',
            'recentPredictions',
            'highRiskAreas',
            'realTimeData',
            'weatherStations',
            'kecamatanData',
            'userLocation',
            'userArea',
            'lastYear',
            'nextYear',
            'userCoordinates',
            'isDownloadRequest'
        ));
    }
    
    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'sometimes|numeric',
            'no_redirect' => 'sometimes|boolean' // Tambahkan flag untuk mencegah redirect
        ]);
        
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $accuracy = $request->input('accuracy', 100);
        $noRedirect = $request->input('no_redirect', false);
        
        // Dapatkan nama kecamatan terdekat
        $area = $this->getNearestKecamatanName($latitude, $longitude);
        
        // Simpan ke session
        session([
            'user_latitude' => $latitude,
            'user_longitude' => $longitude,
            'user_area' => $area,
            'user_accuracy' => $accuracy,
            'user_location_updated_at' => Carbon::now(),
            'location_source' => 'manual_update'
        ]);
        
        // Juga simpan ke database jika user sudah login
    if (Auth::check()) {
        try {
            $user = Auth::user();
            $user->last_latitude = $latitude;
            $user->last_longitude = $longitude;
            $user->last_location_area = $area;
            $user->last_location_update = Carbon::now();
            $user->save();
        } catch (\Exception $e) {
            // Kolom mungkin belum ada di tabel users, skip saja
            \Log::warning('Could not save user location to DB: ' . $e->getMessage());
        }
    }
        
        // Jika request dari AJAX atau no_redirect=true, return JSON
        if ($request->expectsJson() || $noRedirect) {
            return response()->json([
                'success' => true,
                'area' => $area,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'coordinates' => number_format($latitude, 6) . ', ' . number_format($longitude, 6),
                'accuracy' => $accuracy,
                'message' => 'Lokasi berhasil diperbarui ke ' . $area,
                'nearest_station' => $this->getNearestStationInfo($latitude, $longitude)
            ]);
        }
        
        // Jika request biasa, redirect dengan parameter GET
        return redirect()->route('dashboard', [
            'selected_lat' => $latitude,
            'selected_lng' => $longitude,
            'selected_area' => $area
        ])->with('success', 'Lokasi berhasil diperbarui ke ' . $area);
    }
    
    private function getNearestStationInfo($lat, $lng)
    {
        try {
            $stations = Station::all();
            $nearest = null;
            $minDistance = PHP_FLOAT_MAX;
            
            foreach ($stations as $station) {
                $distance = $this->calculateDistance(
                    $lat, $lng,
                    $station->latitude, $station->longitude
                );
                
                if ($distance < $minDistance) {
                    $minDistance = $distance;
                    $nearest = $station;
                }
            }
            
            return $nearest ? [
                'name' => $nearest->name,
                'distance' => round($minDistance, 2),
                'code' => $nearest->code,
                'status' => $nearest->status,
                'coordinates' => $nearest->latitude . ', ' . $nearest->longitude
            ] : [
                'name' => 'Stasiun BMKG Panjang',
                'distance' => 5.2,
                'code' => 'BMKG001',
                'status' => 'active',
                'coordinates' => '-5.47791, 105.28803'
            ];
            
        } catch (\Exception $e) {
            return [
                'name' => 'Stasiun BMKG Panjang',
                'distance' => 5.2,
                'code' => 'BMKG001',
                'status' => 'active',
                'coordinates' => '-5.47791, 105.28803'
            ];
        }
    }
    
    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371; // km
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng/2) * sin($dLng/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }

    /**
     * Determine user location with several fallbacks:
     * 1) session (previously saved)
     * 2) request GET parameters selected_lat/selected_lng
     * 3) custom header X-User-Location (JSON)
     * 4) default Bandar Lampung
     */
    private function getUserLocation(Request $request)
    {
        // Default location: Bandar Lampung
        $latitude = -5.397222;
        $longitude = 105.258056;
        $area = 'Bandar Lampung';

        // Priority 1: session
        if (session()->has('user_latitude') && session()->has('user_longitude')) {
            $latitude = session('user_latitude');
            $longitude = session('user_longitude');
            $area = session('user_area', $this->getNearestKecamatanName($latitude, $longitude));

            return [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'area' => $area,
                'coordinates' => number_format($latitude, 6) . ', ' . number_format($longitude, 6),
                'is_detected' => true,
                'source' => 'session'
            ];
        }

        // Priority 2: explicit GET params (e.g., after manual selection)
        if ($request->has('selected_lat') && $request->has('selected_lng')) {
            $latitude = (float) $request->input('selected_lat');
            $longitude = (float) $request->input('selected_lng');
            $area = $request->input('selected_area', $this->getNearestKecamatanName($latitude, $longitude));

            // Save to session
            session([
                'user_latitude' => $latitude,
                'user_longitude' => $longitude,
                'user_area' => $area,
                'location_source' => 'manual_selection'
            ]);

            return [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'area' => $area,
                'coordinates' => number_format($latitude, 6) . ', ' . number_format($longitude, 6),
                'is_detected' => true,
                'source' => 'manual_selection'
            ];
        }

        // Priority 3: header X-User-Location (expects JSON {latitude,longitu de})
        if ($request->hasHeader('X-User-Location')) {
            $payload = json_decode($request->header('X-User-Location'), true);
            if (is_array($payload) && isset($payload['latitude'], $payload['longitude'])) {
                $latitude = (float) $payload['latitude'];
                $longitude = (float) $payload['longitude'];
                $area = $this->getNearestKecamatanName($latitude, $longitude);

                // Save to session
                session([
                    'user_latitude' => $latitude,
                    'user_longitude' => $longitude,
                    'user_area' => $area,
                    'location_source' => 'browser_detection'
                ]);

                return [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'area' => $area,
                    'coordinates' => number_format($latitude, 6) . ', ' . number_format($longitude, 6),
                    'is_detected' => true,
                    'source' => 'browser_detection'
                ];
            }
        }

        // Fallback default
        return [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'area' => $area,
            'coordinates' => number_format($latitude, 6) . ', ' . number_format($longitude, 6),
            'is_detected' => false,
            'source' => 'default'
        ];
    }
    
    public function refreshData(Request $request)
    {
        $userLocation = $this->getUserLocation($request);
        $stats = $this->getDashboardStats();
        $currentWeather = $this->getCurrentWeatherData($userLocation);
        $realTimeData = $this->getRealTimeRainfallData($userLocation);
        $weatherStations = $this->getWeatherStationsStatus();
        
        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'currentWeather' => $currentWeather,
                'realTimeData' => $realTimeData,
                'weatherStations' => $weatherStations,
                'userLocation' => $userLocation,
                'lastUpdated' => Carbon::now()->format('H:i:s'),
            ]
        ]);
    }
    
    public function getChartData(Request $request)
    {
        $userLocation = $this->getUserLocation($request);
        $monthlyData = $this->getMonthlyRainfallData();
        $realTimeData = $this->getRealTimeRainfallData($userLocation);
        
        return response()->json([
            'success' => true,
            'monthlyData' => $monthlyData,
            'realTimeData' => $realTimeData
        ]);
    }

    public function getUserLocationWeather(Request $request)
    {
        try {
            $latitude = $request->input('lat', session('user_latitude', -5.397222));
            $longitude = $request->input('lng', session('user_longitude', 105.258056));
            
            $weatherData = $this->generateWeatherForLocation($latitude, $longitude);
            $nearestKecamatan = $this->getNearestKecamatanName($latitude, $longitude);
            
            // Update session
            session([
                'user_latitude' => $latitude,
                'user_longitude' => $longitude,
                'user_area' => $nearestKecamatan
            ]);
            
            $nearestStation = $this->getNearestStationInfo($latitude, $longitude);
            
            return response()->json([
                'success' => true,
                'user_location' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'city' => $nearestKecamatan,
                    'accuracy' => $request->input('accuracy', 100),
                    'coordinates' => number_format($latitude, 6) . ', ' . number_format($longitude, 6)
                ],
                'weather' => $weatherData,
                'nearest_station' => $nearestStation,
                'predictions' => $this->generateLocationPredictions($latitude, $longitude),
                'flood_risk' => $this->calculateLocationFloodRisk($latitude, $longitude, $weatherData['precipitation']),
                'recommendations' => $this->getLocationRecommendations($weatherData['precipitation'])
            ]);
            
        } catch (\Exception $e) {
            Log::error('Location weather error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data lokasi'
            ], 500);
        }
    }

    private function getCurrentWeatherData($userLocation = null)
    {
        try {
            // Jika ada lokasi pengguna, cari data terdekat berdasarkan lokasi
            if ($userLocation && isset($userLocation['latitude']) && $userLocation['is_detected']) {
                $weatherData = $this->generateWeatherForLocation(
                    $userLocation['latitude'], 
                    $userLocation['longitude']
                );
                
                return array_merge($weatherData, [
                    'city' => $userLocation['area'] ?? 'Bandar Lampung',
                    'timestamp' => now(),
                    'data_source' => 'Location-based Data',
                    'is_user_location' => true,
                    'user_latitude' => $userLocation['latitude'],
                    'user_longitude' => $userLocation['longitude'],
                    'user_coordinates' => $userLocation['coordinates'] ?? 
                        number_format($userLocation['latitude'], 6) . ', ' . 
                        number_format($userLocation['longitude'], 6)
                ]);
            }
            
            // Fallback ke data terbaru dari database
            $latestData = DB::table('rainfall_data')
                ->whereDate('tanggal', '>=', Carbon::now()->subDays(1))
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($latestData) {
                return [
                    'temperature' => $latestData->suhu ?? 28,
                    'humidity' => $latestData->kelembaban ?? 75,
                    'pressure' => $latestData->pressure ?? 1013,
                    'description' => $this->getWeatherDescription($latestData->curah_hujan ?? 0),
                    'icon' => $this->getWeatherIcon($latestData->curah_hujan ?? 0),
                    'icon_color' => $this->getWeatherColor($latestData->curah_hujan ?? 0),
                    'wind_speed' => $latestData->kecepatan_angin ?? 5,
                    'wind_direction' => $latestData->wind_direction ?? 'E',
                    'precipitation' => $latestData->curah_hujan ?? 0,
                    'uv_index' => $latestData->uv_index ?? 8,
                    'visibility' => $latestData->visibility ?? 10,
                    'feels_like' => round(($latestData->suhu ?? 28) + (($latestData->kelembaban ?? 75) / 100) * 2),
                    'sunrise' => '05:45',
                    'sunset' => '18:15',
                    'city' => 'Bandar Lampung',
                    'timestamp' => $latestData->created_at ?? now(),
                    'aqi' => $latestData->aqi ?? 50,
                    'rain_probability' => $this->calculateRainProbability($latestData),
                    'rain_intensity' => $this->getRainIntensity($latestData->curah_hujan ?? 0),
                    'data_source' => $latestData->source ?? 'BMKG',
                    'is_user_location' => false,
                    'user_coordinates' => '-5.397222, 105.258056'
                ];
            }
        } catch (\Exception $e) {
            Log::error('Current weather error: ' . $e->getMessage());
            return $this->getFallbackWeatherData();
        }
    }
    
    private function getFallbackWeatherData()
    {
        $hour = date('H');
        $temperature = 28 + sin($hour / 24 * 2 * pi()) * 3;
        
        return [
            'temperature' => round($temperature),
            'humidity' => rand(70, 90),
            'pressure' => 1013 + rand(-5, 5),
            'description' => 'Cerah Berawan',
            'icon' => 'cloud-sun',
            'icon_color' => '#87CEEB',
            'wind_speed' => rand(5, 20),
            'wind_direction' => 'E',
            'precipitation' => rand(0, 100) / 10,
            'uv_index' => rand(3, 11),
            'visibility' => rand(5, 15),
            'feels_like' => round($temperature + rand(-2, 2)),
            'sunrise' => '05:45',
            'sunset' => '18:15',
            'city' => 'Bandar Lampung',
            'timestamp' => now(),
            'aqi' => rand(30, 80),
            'rain_probability' => rand(10, 80),
            'rain_intensity' => 'Ringan',
            'data_source' => 'System Generated',
            'is_user_location' => false,
            'user_coordinates' => '-5.397222, 105.258056'
        ];
    }
    
    private function generateWeatherForLocation($lat, $lng)
    {
        $baseTemp = 28;
        $baseHumidity = 75;
        
        $hour = date('H');
        $temperature = $baseTemp + sin($hour / 24 * 2 * pi()) * 3;
        
        // Adjust berdasarkan lokasi di Bandar Lampung
        if ($lat < -5.3) $temperature += 2; // Area selatan lebih hangat
        if ($lat > -5.2) $temperature -= 1; // Area utara lebih dingin
        
        $humidity = $baseHumidity + cos($hour / 24 * 2 * pi()) * 10;
        if ($lng > 105.25) $humidity += 5; // Area timur lebih lembab
        
        $rainfall = $this->calculateRainfallForLocation($lat, $lng);
        $windSpeed = $this->calculateWindSpeedForLocation($lat, $lng);
        $uvIndex = $this->calculateUVIndexForLocation($lat, $lng, $hour);
        
        return [
            'temperature' => round($temperature, 1),
            'humidity' => round($humidity, 1),
            'pressure' => 1013 + rand(-5, 5),
            'wind_speed' => round($windSpeed, 1),
            'wind_direction' => $this->getWindDirection($lng),
            'precipitation' => round($rainfall, 1),
            'uv_index' => round($uvIndex, 0),
            'visibility' => $rainfall > 10 ? rand(5, 10) : rand(10, 15),
            'feels_like' => round($temperature + ($humidity / 100) * 2),
            'description' => $this->getWeatherDescription($rainfall),
            'icon' => $this->getWeatherIcon($rainfall),
            'icon_color' => $this->getWeatherColor($rainfall),
            'rain_probability' => $this->calculateRainProbabilityFromData($rainfall, $humidity),
            'rain_intensity' => $this->getRainIntensity($rainfall),
            'data_source' => 'Location-based Simulation',
            'timestamp' => now(),
            'user_coordinates' => number_format($lat, 6) . ', ' . number_format($lng, 6)
        ];
    }
    
    private function calculateRainfallForLocation($lat, $lng)
    {
        $baseRainfall = rand(0, 50) / 10;
        
        // Area dengan curah hujan lebih tinggi (Rajabasa, Teluk Betung)
        if ($lat < -5.4 && $lng > 105.25) {
            $baseRainfall += rand(10, 30) / 10;
        }
        
        // Area pantai (Panjang) lebih sedikit hujan
        if ($lat < -5.45 && $lng > 105.28) {
            $baseRainfall -= rand(5, 15) / 10;
        }
        
        $hour = date('H');
        // Jam sore lebih berpotensi hujan
        if ($hour >= 14 && $hour <= 18) {
            $baseRainfall += rand(5, 20) / 10;
        }
        
        // Musim hujan di Bandar Lampung (Okt-Mar)
        $month = date('n');
        if ($month >= 10 || $month <= 3) {
            $baseRainfall += rand(10, 30) / 10;
        }
        
        $weatherEvent = rand(1, 100);
        if ($weatherEvent > 90) {
            $baseRainfall += rand(30, 80) / 10;
        } elseif ($weatherEvent > 70) {
            $baseRainfall += rand(10, 30) / 10;
        }
        
        return max(0, $baseRainfall);
    }
    
    private function calculateWindSpeedForLocation($lat, $lng)
    {
        $baseSpeed = 5;
        
        // Area pantai (Panjang, Teluk Betung) lebih berangin
        if ($lat < -5.45) {
            $baseSpeed += rand(5, 15);
        }
        
        // Area perbukitan (Sukarame) lebih tenang
        if ($lat > -5.35 && $lng < 105.25) {
            $baseSpeed -= rand(2, 8);
        }
        
        // Siang hari lebih berangin
        $hour = date('H');
        if ($hour >= 10 && $hour <= 16) {
            $baseSpeed += rand(3, 10);
        }
        
        return max(0, $baseSpeed);
    }
    
    private function calculateUVIndexForLocation($lat, $lng, $hour)
    {
        $baseUV = 8;
        
        // Siang hari UV lebih tinggi
        $timeFactor = 1 - abs($hour - 12) / 12;
        
        // Area terbuka (pantai, lapangan) UV lebih tinggi
        if ($lat < -5.45 || ($lat > -5.35 && $lng < 105.22)) {
            $baseUV += 2;
        }
        
        return round($baseUV * $timeFactor);
    }
    
    private function getWeatherDescription($rainfall)
    {
        if ($rainfall <= 0.1) return 'Cerah';
        if ($rainfall <= 5) return 'Hujan Ringan';
        if ($rainfall <= 20) return 'Hujan Sedang';
        return 'Hujan Lebat';
    }
    
    private function getWeatherIcon($rainfall)
    {
        if ($rainfall <= 0.1) return 'sun';
        if ($rainfall <= 5) return 'cloud-rain';
        if ($rainfall <= 20) return 'cloud-showers-heavy';
        return 'cloud-showers-heavy';
    }
    
    private function getWeatherColor($rainfall)
    {
        if ($rainfall <= 0.1) return '#FFD700';
        if ($rainfall <= 5) return '#4682B4';
        if ($rainfall <= 20) return '#1E90FF';
        return '#4169E1';
    }
    
    private function calculateRainProbability($data)
    {
        $baseProbability = 30;
        
        if ($data) {
            if (isset($data->humidity) && $data->humidity > 80) $baseProbability += 30;
            if (isset($data->pressure) && $data->pressure < 1000) $baseProbability += 20;
            if (isset($data->cloud_cover) && $data->cloud_cover > 70) $baseProbability += 20;
        }
        
        return min(90, $baseProbability);
    }
    
    private function calculateRainProbabilityFromData($rainfall, $humidity)
    {
        $baseProbability = 30;
        if ($rainfall > 0) $baseProbability += 30;
        if ($humidity > 80) $baseProbability += 20;
        if ($rainfall > 10) $baseProbability += 10;
        
        return min(90, $baseProbability);
    }
    
    private function getRainIntensity($rainfall)
    {
        if ($rainfall <= 0.1) return 'Tidak ada';
        if ($rainfall <= 5) return 'Ringan';
        if ($rainfall <= 20) return 'Sedang';
        if ($rainfall <= 50) return 'Lebat';
        return 'Sangat Lebat';
    }

    private function getDashboardStats()
    {
        $stats = [
            'total_predictions' => 0,
            'user_count' => 0,
            'total_rainfall_data' => 0,
            'accuracy_rate' => 0,
            'avg_response_time' => '1.5 detik',
            'active_alerts' => 0,
            'data_updated' => now()->format('H:i:s'),
            'stations_online' => 0,
            'latest_rainfall' => 0,
            'avg_temperature' => 0,
            'flood_warnings' => 0,
            'user_location_data' => 0,
        ];

        try {
            $today = Carbon::today()->toDateString();

            $predictionAgg = DB::table('predictions')
                ->selectRaw('COUNT(*) as total_predictions')
                ->selectRaw('COUNT(actual_rainfall) as total_verified')
                ->selectRaw('COUNT(CASE WHEN actual_rainfall IS NOT NULL AND ABS(predicted_rainfall - actual_rainfall) <= 5 THEN 1 END) as accurate_count')
                ->first();

            $stats['total_predictions'] = (int) ($predictionAgg->total_predictions ?? 0);
            $verified = (int) ($predictionAgg->total_verified ?? 0);
            $stats['accuracy_rate'] = $verified > 0
                ? round(((int) $predictionAgg->accurate_count / $verified) * 100, 1)
                : 85.5;

            $userAgg = DB::table('users')
                ->selectRaw('COUNT(*) as user_count')
                ->selectRaw('COUNT(CASE WHEN last_latitude IS NOT NULL AND last_longitude IS NOT NULL THEN 1 END) as user_location_data')
                ->first();
            $stats['user_count'] = (int) ($userAgg->user_count ?? 0);
            $stats['user_location_data'] = (int) ($userAgg->user_location_data ?? 0);

            $rainfallAgg = DB::table('rainfall_data')
                ->selectRaw('COUNT(*) as total_rainfall_data')
                ->selectRaw('AVG(CASE WHEN DATE(created_at) = ? THEN suhu END) as avg_temp_today', [$today])
                ->selectRaw('COUNT(CASE WHEN DATE(created_at) = ? AND curah_hujan > 50 THEN 1 END) as flood_warnings', [$today])
                ->first();
            $stats['total_rainfall_data'] = (int) ($rainfallAgg->total_rainfall_data ?? 0);
            $stats['avg_temperature'] = round($rainfallAgg->avg_temp_today ?? 28, 1);
            $stats['flood_warnings'] = (int) ($rainfallAgg->flood_warnings ?? 0);

            $stats['stations_online'] = DB::table('stations')->count();

            $latestRainfall = RainfallData::latest('created_at')->select('curah_hujan')->first();
            $stats['latest_rainfall'] = $latestRainfall ? ($latestRainfall->curah_hujan ?? 0) : 0;

            if ($this->hasTableCached('alerts')) {
                $stats['active_alerts'] = DB::table('alerts')
                    ->where('status', 'active')
                    ->count();
            }
                
        } catch (\Exception $e) {
            Log::error('Dashboard stats error: ' . $e->getMessage());
        }

        return $stats;
    }

    private function hasTableCached(string $table): bool
    {
        return Cache::remember("schema_has_{$table}", 3600, fn () => Schema::hasTable($table));
    }

    private function resolveReportYear(int $preferredYear): int
    {
        return Cache::remember("resolved_report_year_{$preferredYear}", 3600, function () use ($preferredYear) {
            try {
                if (RainfallData::whereYear('tanggal', $preferredYear)->exists()) {
                    return $preferredYear;
                }
                $latestDate = RainfallData::max('tanggal');
                if ($latestDate) {
                    return (int) Carbon::parse($latestDate)->year;
                }
                if ($this->hasTableCached('weather_data')) {
                    $latestWeatherDate = DB::table('weather_data')->max('date');
                    if ($latestWeatherDate) {
                        return (int) Carbon::parse($latestWeatherDate)->year;
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Resolve report year failed: ' . $e->getMessage());
            }

            return $preferredYear;
        });
    }

    private function monthSqlExpression(string $column): string
    {
        return match (DB::getDriverName()) {
            'pgsql' => "EXTRACT(MONTH FROM {$column})::int",
            'sqlite' => "CAST(strftime('%m', {$column}) AS INTEGER)",
            default => "MONTH({$column})",
        };
    }

    private function hourSqlExpression(string $column): string
    {
        return match (DB::getDriverName()) {
            'pgsql' => "EXTRACT(HOUR FROM {$column})::int",
            'sqlite' => "CAST(strftime('%H', {$column}) AS INTEGER)",
            default => "HOUR({$column})",
        };
    }

    private function getMonthlyRainfallData($year = null)
    {
        try {
            $currentYear = $this->resolveReportYear((int) ($year ?? date('Y')));
            
            return Cache::remember('monthly_rainfall_batch_' . $currentYear, 3600, function () use ($currentYear) {
                $monthlyData = [];
                $monthExpr = $this->monthSqlExpression('tanggal');
                
                // Fetch all data for the year in ONE query
                $results = RainfallData::whereYear('tanggal', $currentYear)
                    ->select(
                        DB::raw("{$monthExpr} as month_num"),
                        DB::raw('AVG(curah_hujan) as avg_rainfall'),
                        DB::raw('SUM(curah_hujan) as total_rainfall'),
                        DB::raw('COUNT(CASE WHEN curah_hujan > 0 THEN 1 END) as rainy_days')
                    )
                    ->groupBy(DB::raw($monthExpr))
                    ->get()
                    ->keyBy('month_num');

                // Fallback to weather_data (BMKG 2025) if rainfall_data has no rows for that year
                if ($results->isEmpty() && Schema::hasTable('weather_data')) {
                    $weatherMonthExpr = $this->monthSqlExpression('date');
                    $results = DB::table('weather_data')
                        ->whereYear('date', $currentYear)
                        ->select(
                            DB::raw("{$weatherMonthExpr} as month_num"),
                            DB::raw('AVG(COALESCE(rr, 0)) as avg_rainfall'),
                            DB::raw('SUM(COALESCE(rr, 0)) as total_rainfall'),
                            DB::raw('COUNT(CASE WHEN COALESCE(rr, 0) > 0 THEN 1 END) as rainy_days')
                        )
                        ->groupBy(DB::raw($weatherMonthExpr))
                        ->get()
                        ->keyBy('month_num');
                }

                for ($month = 1; $month <= 12; $month++) {
                    $data = $results->get($month);
                    
                    $monthlyData[] = [
                        'month' => Carbon::create()->month($month)->format('M'),
                        'rainfall' => round($data->avg_rainfall ?? 0, 1),
                        'total_rainfall' => round($data->total_rainfall ?? 0, 1),
                        'days' => $data->rainy_days ?? 0,
                        'trend' => $this->getTrend($month),
                    ];
                }
                
                return $monthlyData;
            });
            
        } catch (\Exception $e) {
            Log::error('Monthly rainfall error: ' . $e->getMessage());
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
    }
    
    private function getTrend($month)
    {
        if ($month >= 10 || $month <= 3) {
            return 'up';
        }
        return 'down';
    }


    private function getHighRiskAreas()
    {
        return Cache::remember('high_risk_areas', 600, function () {
            try {
                if (!$this->hasTableCached('kecamatans')) {
                    return [
                        ['name' => 'Rajabasa', 'risk' => 85, 'rainfall' => 140, 'alert' => 'high'],
                        ['name' => 'Teluk Betung', 'risk' => 78, 'rainfall' => 130, 'alert' => 'medium'],
                        ['name' => 'Sukarame', 'risk' => 72, 'rainfall' => 120, 'alert' => 'medium'],
                        ['name' => 'Panjang', 'risk' => 65, 'rainfall' => 110, 'alert' => 'low'],
                        ['name' => 'Kedamaian', 'risk' => 60, 'rainfall' => 105, 'alert' => 'low'],
                    ];
                }
                
                $areas = DB::table('rainfall_data as rd')
                    ->join('kecamatans as k', DB::raw('LOWER(rd.kecamatan)'), '=', DB::raw('LOWER(k.name)'))
                    ->select(
                        'k.name',
                        DB::raw('AVG(rd.curah_hujan) as avg_rainfall'),
                        DB::raw('MAX(rd.curah_hujan) as max_rainfall'),
                        DB::raw('COUNT(CASE WHEN rd.curah_hujan > 50 THEN 1 END) as flood_days')
                    )
                    ->whereDate('rd.tanggal', '>=', Carbon::now()->subDays(7))
                    ->groupBy('k.id', 'k.name')
                    ->orderByDesc('avg_rainfall')
                    ->take(5)
                    ->get();

                if ($areas->isEmpty()) {
                    return Kecamatan::orderByDesc('avg_flood_risk')
                        ->take(5)
                        ->get()
                        ->map(function ($k) {
                            $risk = round($k->avg_flood_risk ?? 60);
                            return [
                                'name' => $k->name,
                                'risk' => $risk,
                                'rainfall' => round($k->avg_rainfall ?? 0, 1),
                                'max_rainfall' => round($k->avg_rainfall ?? 0, 1),
                                'alert' => $this->getAlertLevel($risk),
                            ];
                        })->toArray();
                }
                
                return $areas->map(function ($area) {
                    $risk = $this->calculateRisk($area->avg_rainfall, $area->flood_days);
                    
                    return [
                        'name' => $area->name,
                        'risk' => $risk,
                        'rainfall' => round($area->avg_rainfall, 1),
                        'max_rainfall' => round($area->max_rainfall, 1),
                        'alert' => $this->getAlertLevel($risk),
                    ];
                })->toArray();
                
            } catch (\Exception $e) {
                Log::error('High risk areas error: ' . $e->getMessage());
                return [
                    ['name' => 'Rajabasa', 'risk' => 85, 'rainfall' => 140, 'alert' => 'high'],
                    ['name' => 'Teluk Betung', 'risk' => 78, 'rainfall' => 130, 'alert' => 'medium'],
                    ['name' => 'Sukarame', 'risk' => 72, 'rainfall' => 120, 'alert' => 'medium'],
                    ['name' => 'Panjang', 'risk' => 65, 'rainfall' => 110, 'alert' => 'low'],
                    ['name' => 'Kedamaian', 'risk' => 60, 'rainfall' => 105, 'alert' => 'low'],
                ];
            }
        });
    }
    
    private function calculateRisk($rainfall, $floodDays)
    {
        $baseRisk = min(100, ($rainfall / 100) * 60);
        $floodRisk = $floodDays * 10;
        return min(100, round($baseRisk + $floodRisk));
    }
    
    private function getAlertLevel($risk)
    {
        if ($risk >= 70) return 'high';
        if ($risk >= 50) return 'medium';
        return 'low';
    }

    private function getRealTimeRainfallData($userLocation = null)
    {
        // Cache per area to make it "sat-set" (ultra fast)
        $area = $userLocation['area'] ?? 'Bandar Lampung';
        return Cache::remember('realtime_rainfall_' . $area, 120, function () use ($userLocation) {
            try {
                $data = [];
                $now = Carbon::now();
                
                // Fetch all data for the last 24 hours in ONE query
                $hourExpr = $this->hourSqlExpression('created_at');
                $results = RainfallData::where('created_at', '>=', $now->copy()->subHours(23)->startOfHour())
                    ->select(
                        DB::raw("{$hourExpr} as hour_num"),
                        DB::raw('AVG(suhu) as avg_temp'),
                        DB::raw('AVG(kelembaban) as avg_humidity'),
                        DB::raw('SUM(curah_hujan) as total_rainfall'),
                        DB::raw('COUNT(*) as data_count')
                    )
                    ->groupBy(DB::raw($hourExpr))
                    ->get()
                    ->keyBy('hour_num');

                $locationFactor = $userLocation ? $this->getLocationFactor($userLocation) : 1;
                
                for ($i = 23; $i >= 0; $i--) {
                    $hourObj = $now->copy()->subHours($i);
                    $hourNum = (int) $hourObj->format('H');
                    $hourData = $results->get($hourNum);
                    
                    $baseRainfall = $hourData->total_rainfall ?? 0;
                    $adjustedRainfall = $baseRainfall * $locationFactor;
                    
                    $data[] = [
                        'hour' => sprintf('%02d:00', $hourNum),
                        'rainfall' => round($adjustedRainfall, 1),
                        'temperature' => round(($hourData->avg_temp ?? 28) + $this->getTemperatureAdjustment($userLocation), 1),
                        'humidity' => round(($hourData->avg_humidity ?? 75) + $this->getHumidityAdjustment($userLocation), 1),
                        'data_points' => $hourData->data_count ?? 0,
                        'is_adjusted' => $userLocation ? true : false,
                    ];
                }
                
                return $data;
                
            } catch (\Exception $e) {
                Log::error('Real time rainfall error: ' . $e->getMessage());
                return $this->getFallbackRealTimeData();
            }
        });
    }
    
    private function getFallbackRealTimeData()
    {
        $data = [];
        for ($i = 23; $i >= 0; $i--) {
            $hour = date('H', strtotime("-$i hours"));
            $data[] = [
                'hour' => $hour . ':00',
                'rainfall' => rand(0, 50) / 10,
                'temperature' => 28 + sin($i / 24 * 2 * pi()) * 3,
                'humidity' => rand(70, 90),
                'data_points' => rand(1, 5),
                'is_adjusted' => false,
            ];
        }
        return $data;
    }

    private function getLocationFactor($userLocation)
    {
        if (!$userLocation) return 1;
        
        $lat = $userLocation['latitude'];
        $lng = $userLocation['longitude'];
        
        // Area dengan curah hujan tinggi
        if ($lat < -5.4 && $lng > 105.25) {
            return 1.3; // Rajabasa, Teluk Betung
        }
        
        // Area dengan curah hujan sedang
        if ($lat > -5.35 && $lng < 105.25) {
            return 1.1; // Sukarame, Kedamaian
        }
        
        // Area pantai (kurang hujan)
        if ($lat < -5.45) {
            return 0.8; // Panjang
        }
        
        return 1;
    }
    
    private function getTemperatureAdjustment($userLocation)
    {
        if (!$userLocation) return 0;
        
        $lat = $userLocation['latitude'];
        
        // Area selatan lebih hangat
        if ($lat < -5.3) return 2;
        
        // Area utara lebih dingin
        if ($lat > -5.2) return -1;
        
        return 0;
    }
    
    private function getHumidityAdjustment($userLocation)
    {
        if (!$userLocation) return 0;
        
        $lng = $userLocation['longitude'];
        
        // Area timur lebih lembab
        if ($lng > 105.25) return 5;
        
        // Area barat lebih kering
        if ($lng < 105.2) return -3;
        
        return 0;
    }
    
    private function getRecentPredictions()
    {
        return Cache::remember('recent_predictions', 300, function() {
            try {
                return Prediction::with('user:id,name')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(function ($prediction) {
                        return [
                            'id' => $prediction->id,
                            'kecamatan' => $prediction->kecamatan,
                            'predicted_rainfall' => $prediction->predicted_rainfall,
                            'actual_rainfall' => $prediction->actual_rainfall,
                            'accuracy' => $prediction->actual_rainfall ? 
                                round(100 - (abs($prediction->predicted_rainfall - $prediction->actual_rainfall) / $prediction->actual_rainfall * 100), 1) : 
                                null,
                            'created_at' => $prediction->created_at->format('d M H:i'),
                            'user_name' => $prediction->user->name ?? 'System',
                            'status' => $prediction->actual_rainfall ? 'verified' : 'pending',
                        ];
                    });
            } catch (\Exception $e) {
                Log::error('Recent predictions error: ' . $e->getMessage());
                return collect([]);
            }
        });
    }

    private function getWeatherStationsStatus()
    {
        return Cache::remember('weather_stations_status', 300, function() {
            try {
                return Station::all()
                    ->map(function ($station) {
                        return [
                            'name' => $station->name,
                            'status' => $station->status ?? 'active',
                            'last_update' => $station->updated_at ? Carbon::parse($station->updated_at)->diffForHumans() : 'Never',
                            'latitude' => $station->latitude,
                            'longitude' => $station->longitude,
                            'rainfall' => $station->last_rainfall ?? 0,
                            'battery' => $station->battery_level ?? 100,
                            'code' => $station->code,
                            'location' => $station->location,
                            'elevation' => $station->elevation,
                            'coordinates' => $station->latitude . ', ' . $station->longitude
                        ];
                    });
            } catch (\Exception $e) {
                Log::error('Weather stations error: ' . $e->getMessage());
                return collect([]);
            }
        });
    }
    
    private function getKecamatanData()
    {
        return Cache::remember('kecamatan_data_batch', 300, function () {
            try {
                if (!$this->hasTableCached('kecamatans')) {
                    return collect([]);
                }
                
                // Fetch latest rainfall per kecamatan using portable subquery
                $latestPerKecamatan = DB::table('rainfall_data')
                    ->select('kecamatan', DB::raw('MAX(id) as max_id'))
                    ->groupBy('kecamatan');

                $latestRows = DB::table('rainfall_data as rd')
                    ->joinSub($latestPerKecamatan, 'latest_ids', function ($join) {
                        $join->on('rd.id', '=', 'latest_ids.max_id');
                    })
                    ->get()
                    ->keyBy(fn ($row) => strtolower($row->kecamatan));

                return Kecamatan::all()
                    ->map(function ($kecamatan) use ($latestRows) {
                        $latest = $latestRows->get(strtolower($kecamatan->name));
                        return [
                            'id' => $kecamatan->id,
                            'name' => $kecamatan->name,
                            'latest_rainfall' => $latest->curah_hujan ?? ($kecamatan->avg_rainfall ?? 0),
                            'latest_update' => $latest->created_at ?? $kecamatan->updated_at,
                            'latitude' => $kecamatan->latitude ?? -5.397222,
                            'longitude' => $kecamatan->longitude ?? 105.258056,
                            'coordinates' => ($kecamatan->latitude ?? -5.397222) . ', ' . ($kecamatan->longitude ?? 105.258056)
                        ];
                    });
            } catch (\Exception $e) {
                Log::error('Kecamatan data error: ' . $e->getMessage());
                return collect([]);
            }
        });
    }
    
    private function getNearestKecamatanName($lat, $lng)
    {
        try {
            if (!$this->hasTableCached('kecamatans')) {
                // Data lengkap 20 kecamatan Bandar Lampung dengan koordinat
                $kecamatans = [
                    'Tanjung Karang Barat' => [-5.42444, 105.24222],
                    'Tanjung Karang Pusat' => [-5.41667, 105.25833],
                    'Tanjung Karang Timur' => [-5.41028, 105.27500],
                    'Rajabasa' => [-5.36275, 105.2297],
                    'Teluk Betung Barat' => [-5.45500, 105.25111],
                    'Teluk Betung Selatan' => [-5.45000, 105.266667],
                    'Teluk Betung Timur' => [-5.44500, 105.28222],
                    'Teluk Betung Utara' => [-5.44000, 105.25556],
                    'Panjang' => [-5.47791, 105.28803],
                    'Kedamaian' => [-5.43291, 105.27265],
                    'Sukabumi' => [-5.40273, 105.28375],
                    'Bumi Waras' => [-5.43487, 105.26758],
                    'Tanjung Senang' => [-5.39167, 105.27500],
                    'Kemiling' => [-5.38722, 105.21389],
                    'Sukarame' => [-5.40631, 105.25345],
                    'Langkapura' => [-5.36139, 105.24111],
                    'Enggal' => [-5.41417, 105.26639],
                    'Kedaton' => [-5.39944, 105.24444],
                    'Labuhan Ratu' => [-5.36389, 105.28056],
                    'Way Halim' => [-5.38472, 105.29028],
                ];
                
                $nearest = 'Bandar Lampung';
                $minDistance = PHP_FLOAT_MAX;
                
                foreach ($kecamatans as $name => $coords) {
                    $distance = sqrt(pow($lat - $coords[0], 2) + pow($lng - $coords[1], 2));
                    if ($distance < $minDistance) {
                        $minDistance = $distance;
                        $nearest = $name;
                    }
                }
                
                return $nearest;
            }
            
            // Compute nearest kecamatan in PHP (cross-DB safe, avoids Postgres acos domain errors)
            $nearestKecamatan = 'Bandar Lampung';
            $minDistance = PHP_FLOAT_MAX;
            foreach (Kecamatan::select('name', 'latitude', 'longitude')->get() as $kecamatan) {
                if ($kecamatan->latitude === null || $kecamatan->longitude === null) {
                    continue;
                }
                $distance = $this->calculateDistance($lat, $lng, (float) $kecamatan->latitude, (float) $kecamatan->longitude);
                if ($distance < $minDistance) {
                    $minDistance = $distance;
                    $nearestKecamatan = $kecamatan->name;
                }
            }
            
            return $nearestKecamatan;
            
        } catch (\Exception $e) {
            Log::error('Get nearest kecamatan error: ' . $e->getMessage());
            return 'Bandar Lampung';
        }
    }
    
    private function getUserAreaName($lat, $lng)
    {
        return $this->getNearestKecamatanName($lat, $lng);
    }
    
    private function calculateLocationFloodRisk($lat, $lng, $rainfall)
    {
        $baseRisk = min(100, ($rainfall / 50) * 60);
        
        $elevationRisk = 0;
        if ($lat < -5.44 && $lng > 105.26) {
            $elevationRisk = 20; // Area rendah Teluk Betung
        } elseif ($lat > -5.36 && $lng < 105.22) {
            $elevationRisk = 10; // Area perbukitan Sukarame
        }
        
        $hour = date('H');
        $timeRisk = ($hour >= 12 && $hour <= 18) ? 10 : 0;
        
        // Musim hujan risk (Okt-Mar)
        $month = date('n');
        $seasonRisk = ($month >= 10 || $month <= 3) ? 15 : 0;
        
        $totalRisk = min(100, round($baseRisk + $elevationRisk + $timeRisk + $seasonRisk));
        
        return [
            'score' => $totalRisk,
            'level' => $totalRisk >= 70 ? 'Tinggi' : ($totalRisk >= 50 ? 'Sedang' : 'Rendah'),
            'factors' => [
                'curah_hujan' => round($baseRisk),
                'elevasi_lokasi' => $elevationRisk,
                'waktu' => $timeRisk,
                'musim' => $seasonRisk
            ]
        ];
    }
    
    private function generateLocationPredictions($lat, $lng)
    {
        $predictions = [];
        $currentHour = date('H');
        
        for ($i = 1; $i <= 6; $i++) {
            $hour = ($currentHour + $i) % 24;
            $predictedRainfall = $this->calculateRainfallForLocation($lat, $lng) * (0.8 + (rand(0, 40) / 100));
            
            $predictions[] = [
                'hour' => sprintf('%02d:00', $hour),
                'rainfall' => round(max(0, $predictedRainfall), 1),
                'probability' => round(min(90, $predictedRainfall * 3 + rand(10, 40))),
                'intensity' => $this->getRainIntensity($predictedRainfall)
            ];
        }
        
        return $predictions;
    }
    
    private function getLocationRecommendations($rainfall)
    {
        if ($rainfall > 30) {
            return [
                'warning' => 'Hujan Lebat',
                'message' => 'Hindari daerah rendah dan saluran air. Waspada potensi banjir.',
                'actions' => [
                    'Periksa saluran air di sekitar',
                    'Siapkan alat penyelamat darurat',
                    'Pantau informasi cuaca terkini'
                ]
            ];
        } elseif ($rainfall > 10) {
            return [
                'warning' => 'Hujan Sedang',
                'message' => 'Gunakan payung atau jas hujan. Hati-hati di jalan licin.',
                'actions' => [
                    'Bawa payung atau jas hujan',
                    'Kurangi kecepatan saat berkendara',
                    'Periksa atap rumah'
                ]
            ];
        } else {
            return [
                'warning' => 'Cuaca Normal',
                'message' => 'Kondisi cuaca normal, tetap waspada perubahan mendadak.',
                'actions' => [
                    'Aktivitas luar ruangan aman',
                    'Tetap pantau prakiraan cuaca',
                    'Siapkan persediaan air'
                ]
            ];
        }
    }
    
    private function getWindDirection($lng)
    {
        $directions = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
        $index = floor(($lng * 1000) % 8);
        return $directions[$index] ?? 'E';
    }
    
    // METODE UNTUK DOWNLOAD (PISAHKAN DARI PROSES LOKASI)
    public function downloadPDF(Request $request)
    {
        try {
            // Simpan session location sebelum download
            $originalLocation = [
                'latitude' => session('user_latitude'),
                'longitude' => session('user_longitude'),
                'area' => session('user_area')
            ];
            
            // Set flag bahwa ini adalah request download
            session(['is_download_request' => true]);
            
            // Generate PDF tanpa mengganggu lokasi user
            $userLat = $request->input('user_lat', session('user_latitude', -5.397222));
            $userLng = $request->input('user_lng', session('user_longitude', 105.258056));
            $userArea = $this->getNearestKecamatanName($userLat, $userLng);
            
            // Data untuk PDF
            $lastYear = $this->resolveReportYear(date('Y') - 1);
            $currentYear = $lastYear + 1;
            $monthlyData = $this->getMonthlyDataForPDF($lastYear);
            
            // Buat data laporan
            $reportData = [];
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            
            foreach ($months as $index => $month) {
                $monthIndex = $index + 1;
                $actual = $monthlyData[$index]['total_rainfall'] ?? 0;
                $predicted = $this->calculateDefaultPrediction($actual, $monthIndex);
                $changePercent = $actual > 0 ? round((($predicted - $actual) / $actual) * 100, 1) : 0;
                
                $reportData[] = [
                    'month' => $month,
                    'actual' => round($actual, 1),
                    'predicted' => round($predicted, 1),
                    'change_percent' => $changePercent,
                    'status' => $this->getRainfallStatus($actual, $predicted)
                ];
            }
            
            // Load view PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.pdf-report', [
                'reportData' => $reportData,
                'lastYear' => $lastYear,
                'nextYear' => $currentYear,
                'generatedDate' => Carbon::now()->format('d F Y H:i:s'),
                'title' => 'LAPORAN CURAH HUJAN BANDAR LAMPUNG',
                'userLocation' => [
                    'area' => $userArea,
                    'latitude' => $userLat,
                    'longitude' => $userLng,
                    'coordinates' => number_format($userLat, 6) . ', ' . number_format($userLng, 6)
                ]
            ]);
            
            $pdf->setPaper('A4', 'landscape');
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'helvetica',
                'dpi' => 96,
                'margin_top' => 10,
                'margin_bottom' => 10,
                'margin_left' => 10,
                'margin_right' => 10,
            ]);
            
            // Kembalikan session ke semula
            session([
                'user_latitude' => $originalLocation['latitude'],
                'user_longitude' => $originalLocation['longitude'],
                'user_area' => $originalLocation['area'],
                'is_download_request' => false
            ]);
            
            return $pdf->download("SkyCast_Rainfall_Report_{$currentYear}_" . date('m_d') . ".pdf");
            
        } catch (\Exception $e) {
            Log::error('PDF Download Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengunduh PDF: ' . $e->getMessage());
        }
    }
    
    private function getMonthlyDataForPDF($year)
    {
        $monthlyData = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();
            
            $data = RainfallData::whereBetween('tanggal', [$startDate, $endDate])
                ->select(
                    DB::raw('SUM(curah_hujan) as total_rainfall'),
                    DB::raw('AVG(curah_hujan) as avg_rainfall'),
                    DB::raw('COUNT(CASE WHEN curah_hujan > 0 THEN 1 END) as rainy_days')
                )
                ->first();
            
            $monthlyData[] = [
                'month' => $month,
                'total_rainfall' => $data->total_rainfall ?? 0,
                'avg_rainfall' => $data->avg_rainfall ?? 0,
                'rainy_days' => $data->rainy_days ?? 0
            ];
        }
        
        return $monthlyData;
    }

    // Re-use prediction helpers so downloadPDF can call them (copied from ExportController)
    private function calculateDefaultPrediction($actual, $month, $area = null)
    {
        $multiplier = 1.0;

        if ($area && (str_contains($area, 'Rajabasa') || str_contains($area, 'Teluk Betung'))) {
            $multiplier = 1.15;
        } elseif ($area && str_contains($area, 'Panjang')) {
            $multiplier = 0.9;
        }

        if ($month >= 10 || $month <= 3) {
            return $actual * 1.07 * $multiplier;
        }

        return $actual * 1.04 * $multiplier;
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
}
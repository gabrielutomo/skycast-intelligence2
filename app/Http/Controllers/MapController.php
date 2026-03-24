<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Prediction;
use App\Models\RainfallData;
use Carbon\Carbon;

class MapController extends Controller
{
    /**
     * Koordinat pusat tiap kecamatan (akurat, konsisten dengan DashboardController)
     */
    /**
     * Koordinat pusat tiap kecamatan (akurat, konsisten dengan DashboardController)
     */
    private static array $COORDS = [
        'Kemiling'             => ['lat' => -5.3872, 'lng' => 105.2139],
        'Langkapura'           => ['lat' => -5.3700, 'lng' => 105.2411],
        'Rajabasa'             => ['lat' => -5.3628, 'lng' => 105.2297],
        'Sukarame'             => ['lat' => -5.3350, 'lng' => 105.2610],
        'Labuhan Ratu'         => ['lat' => -5.3500, 'lng' => 105.2806],
        'Tanjung Senang'       => ['lat' => -5.3750, 'lng' => 105.3050],
        'Way Halim'            => ['lat' => -5.3847, 'lng' => 105.2920],
        'Kedamaian'            => ['lat' => -5.4050, 'lng' => 105.3100],
        'Sukabumi'             => ['lat' => -5.4000, 'lng' => 105.3050],
        'Kedaton'              => ['lat' => -5.3994, 'lng' => 105.2444],
        'Tanjung Karang Pusat' => ['lat' => -5.4167, 'lng' => 105.2583],
        'Enggal'               => ['lat' => -5.4142, 'lng' => 105.2664],
        'Tanjung Karang Timur' => ['lat' => -5.4103, 'lng' => 105.2750],
        'Tanjung Karang Barat' => ['lat' => -5.4244, 'lng' => 105.2422],
        'Bumi Waras'           => ['lat' => -5.4349, 'lng' => 105.2676],
        'Teluk Betung Utara'   => ['lat' => -5.4400, 'lng' => 105.2556],
        'Teluk Betung Barat'   => ['lat' => -5.4550, 'lng' => 105.2511],
        'Teluk Betung Selatan' => ['lat' => -5.4500, 'lng' => 105.2667],
        'Teluk Betung Timur'   => ['lat' => -5.4480, 'lng' => 105.2850],
        'Panjang'              => ['lat' => -5.4779, 'lng' => 105.2880],
    ];

    /**
     * Data Wilayah (Populasi & Luas) - Sumber: BPS B.Lampung 2023/2024
     */
    private static array $METADATA = [
        'Kemiling'             => ['pop' => 83256, 'area' => '21.73 km²'],
        'Langkapura'           => ['pop' => 38164, 'area' => '6.00 km²'],
        'Rajabasa'             => ['pop' => 56458, 'area' => '11.66 km²'],
        'Sukarame'             => ['pop' => 67138, 'area' => '10.92 km²'],
        'Labuhan Ratu'         => ['pop' => 47821, 'area' => '11.27 km²'],
        'Tanjung Senang'       => ['pop' => 61245, 'area' => '12.31 km²'],
        'Way Halim'            => ['pop' => 68256, 'area' => '6.25 km²'],
        'Kedamaian'            => ['pop' => 53457, 'area' => '8.34 km²'],
        'Sukabumi'             => ['pop' => 73178, 'area' => '23.60 km²'],
        'Kedaton'              => ['pop' => 54128, 'area' => '3.33 km²'],
        'Tanjung Karang Pusat' => ['pop' => 52147, 'area' => '2.74 km²'],
        'Enggal'               => ['pop' => 26458, 'area' => '1.63 km²'],
        'Tanjung Karang Timur' => ['pop' => 36478, 'area' => '2.12 km²'],
        'Tanjung Karang Barat' => ['pop' => 63254, 'area' => '11.16 km²'],
        'Bumi Waras'           => ['pop' => 58349, 'area' => '4.52 km²'],
        'Teluk Betung Utara'   => ['pop' => 50504, 'area' => '4.38 km²'],
        'Teluk Betung Barat'   => ['pop' => 38527, 'area' => '18.26 km²'],
        'Teluk Betung Selatan' => ['pop' => 39359, 'area' => '3.49 km²'],
        'Teluk Betung Timur'   => ['pop' => 49926, 'area' => '10.39 km²'],
        'Panjang'              => ['pop' => 74858, 'area' => '14.15 km²'],
    ];

    /**
     * Halaman peta interaktif — data real dari DB
     */
    public function index()
    {
        $kecamatanData = $this->buildKecamatanData();

        $col = collect($kecamatanData);
        return view('map.index', [
            'user'          => Auth::user(),
            'title'         => 'Peta Interaktif',
            'currentTime'   => date('H:i:s'),
            'currentDate'   => date('l, j F Y'),
            'kecamatanData' => $kecamatanData,           // dikirim ke view
            'avgRainfall'   => round($col->avg('rainfall'), 1),
            'highRiskCount' => $col->where('risk', 'high')->count(),
            'safeCount'     => $col->where('risk', 'low')->count(),
            'avgTemp'       => round($col->avg('temperature'), 1),
        ]);
    }

    /**
     * AJAX: live data untuk auto-refresh peta
     */
    public function getLiveData()
    {
        return response()->json([
            'kecamatans'   => $this->buildKecamatanData(),
            'last_updated' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Core: bangun data per kecamatan dari prediksi KNN + historis
     */
    private function buildKecamatanData(): array
    {
        // --- 1. Prediksi KNN terbaru per kecamatan dari tabel flood_prediction_data ---
        $latestPredictions = DB::table('flood_prediction_data')
            ->select(
                'kecamatan',
                'rainfall_mm',
                'temperature_c',
                'humidity_percent',
                'flood_risk_percent',
                'date',
                'created_at'
            )
            ->whereIn('id', function ($q) {
                $q->select(DB::raw('MAX(id)'))
                  ->from('flood_prediction_data')
                  ->groupBy('kecamatan');
            })
            ->get()
            ->keyBy('kecamatan');

        // --- 2. Rata-rata curah hujan historis 30 hari ---
        $historicalAvg = RainfallData::select(
                'kecamatan',
                DB::raw('AVG(curah_hujan) as avg_rain'),
                DB::raw('AVG(suhu)        as avg_suhu'),
                DB::raw('AVG(kelembaban)  as avg_lembab')
            )
            ->where('tanggal', '>=', Carbon::now()->subDays(30))
            ->groupBy('kecamatan')
            ->get()
            ->keyBy('kecamatan');

        $result = [];
        $id = 1;

        foreach (self::$COORDS as $name => $coord) {
            $pred = $latestPredictions->get($name);
            $hist = $historicalAvg->get($name);

            // Prioritas: KNN → historis → nilai default
            $rainfall    = $pred ? (float) $pred->rainfall_mm
                         : ($hist ? round((float) $hist->avg_rain, 1) : 80.0);
            $temperature = $pred ? (float) $pred->temperature_c
                         : ($hist ? round((float) $hist->avg_suhu, 1) : 28.0);
            $humidity    = $pred ? (float) $pred->humidity_percent
                         : ($hist ? round((float) $hist->avg_lembab, 1) : 75.0);

            // Flood risk: dari kolom DB jika ada, atau hitung dari curah hujan
            $floodScore = ($pred && $pred->flood_risk_percent !== null)
                ? (int) $pred->flood_risk_percent
                : $this->calcFloodRisk($rainfall);

            $risk = $floodScore >= 75 ? 'high'
                  : ($floodScore >= 45 ? 'medium' : 'low');

            $meta = self::$METADATA[$name] ?? ['pop' => 0, 'area' => '—'];

            $result[] = [
                'id'              => $id++,
                'name'            => $name,
                'lat'             => $coord['lat'],
                'lng'             => $coord['lng'],
                'population'      => $meta['pop'],
                'area'            => $meta['area'],
                'rainfall'        => round($rainfall, 1),
                'temperature'     => round($temperature, 1),
                'humidity'        => round($humidity, 1),
                'flood_risk'      => $floodScore,
                'risk'            => $risk,
                'source'          => $pred ? 'KNN Prediksi' : ($hist ? 'Data Historis' : 'Default'),
                'prediction_date' => $pred
                    ? Carbon::parse($pred->date)->format('d M Y')
                    : null,
                'last_updated'    => $pred ? Carbon::parse($pred->created_at)->diffForHumans() : 'Belum ada prediksi',
            ];
        }

        return $result;
    }

    private function calcFloodRisk(float $rainfall): int
    {
        return (int) min(100, round(($rainfall / 250) * 100));
    }

    // Route stub

    public function streetView()
    {
        return view('map.street-view', [
            'user'        => Auth::user(),
            'title'       => 'Street View',
            'currentTime' => date('H:i:s'),
            'currentDate' => date('l, j F Y'),
        ]);
    }

    public function live()                { return view('map.live'); }
    public function updateLiveMap()       { return response()->json(['status' => 'success', 'timestamp' => now()->format('Y-m-d H:i:s')]); }
    public function getCoordinates(Request $r) { return response()->json(['lat' => -5.429, 'lng' => 105.262]); }
    public function getRainfallData($id)  { return $this->getLiveData(); }
    public function getKecamatanDetails($id) { return response()->json($this->buildKecamatanData()[$id-1] ?? []); }
    public function getKecamatanHistory($id)  { return response()->json([]); }
    public function getKecamatanForecast($id) { return response()->json([]); }
    public function getWeatherStations()  { return response()->json([]); }
    public function getStationData($id)   { return response()->json([]); }
    public function getFloodAlerts()      { return response()->json([]); }
    public function getAlertDetail($id)   { return response()->json([]); }
    public function toggleLayer(Request $r){ return response()->json(['success' => true]); }
    public function getMapLayers()        { return response()->json([]); }
    public function searchLocation($q)    { return response()->json([]); }
    public function reverseGeocode($lat, $lng) { return response()->json([]); }
    public function exportKecamatanData() { return response()->json([]); }
    public function exportRainfallData()  { return response()->json([]); }
    public function getAllLocations()      { return response()->json($this->buildKecamatanData()); }
    public function getFloodData()        { return response()->json($this->buildKecamatanData()); }
    public function getLiveMapData()      { return response()->json(['kecamatans' => $this->buildKecamatanData()]); }
    public function getKecamatanLiveData($id) { return response()->json([]); }
    public function getLatestRainfall()   { return response()->json([]); }
    public function getActiveAlerts()     { return response()->json([]); }
    public function getStationsStatus()   { return response()->json([]); }
    public function getCurrentMapWeather(){ return response()->json([]); }
    public function convertCoordinates()  { return response()->json([]); }
    public function getKecamatanData()    { return response()->json($this->buildKecamatanData()); }
}
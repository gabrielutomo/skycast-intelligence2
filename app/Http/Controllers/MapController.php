<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MapController extends Controller
{
    /**
     * Display the interactive map page
     */
    public function index()
    {
        return view('map.index', [
            'user' => Auth::user(),
            'title' => 'Peta Interaktif',
            'currentTime' => date('H:i:s'),
            'currentDate' => date('l, j F Y')
        ]);
    }

    /**
     * Display the street view page
     */
    public function streetView()
    {
        return view('map.street-view', [
            'user' => Auth::user(),
            'title' => 'Street View',
            'currentTime' => date('H:i:s'),
            'currentDate' => date('l, j F Y')
        ]);
    }

    /**
     * Get coordinates for location
     */
    public function getCoordinates(Request $request)
    {
        $location = $request->input('location', 'Bandar Lampung');
        
        // Default coordinates for Bandar Lampung
        $coordinates = [
            'lat' => -5.429,
            'lng' => 105.262,
            'location' => $location
        ];
        
        return response()->json($coordinates);
    }

    /**
     * Live map data
     */
    public function live()
    {
        return view('map.live');
    }

    /**
     * Get live map data
     */
    public function getLiveData()
    {
        $data = [
            'kecamatans' => $this->getKecamatanData(),
            'last_updated' => now()->format('Y-m-d H:i:s')
        ];
        
        return response()->json($data);
    }

    /**
     * Get rainfall data for kecamatan
     */
    public function getRainfallData($kecamatanId)
    {
        $rainfallData = [
            'current' => rand(50, 200),
            'today' => rand(100, 300),
            'weekly_avg' => rand(150, 250),
            'monthly_total' => rand(400, 800),
            'risk_level' => $this->calculateRiskLevel($kecamatanId),
            'trend' => rand(-10, 10)
        ];
        
        return response()->json($rainfallData);
    }

    /**
     * Update live map
     */
    public function updateLiveMap()
    {
        $data = [
            'status' => 'success',
            'message' => 'Map data updated successfully',
            'timestamp' => now()->format('Y-m-d H:i:s')
        ];
        
        return response()->json($data);
    }

    /**
     * Helper methods
     */
    private function getKecamatanData()
    {
        return [
            ['id' => 1, 'name' => 'Teluk Betung Barat', 'lat' => -5.4500, 'lng' => 105.2625, 'rainfall' => 156, 'risk' => 'high'],
            ['id' => 2, 'name' => 'Teluk Betung Selatan', 'lat' => -5.4425, 'lng' => 105.2700, 'rainfall' => 142, 'risk' => 'medium'],
            ['id' => 3, 'name' => 'Teluk Betung Utara', 'lat' => -5.4325, 'lng' => 105.2575, 'rainfall' => 135, 'risk' => 'medium'],
            ['id' => 4, 'name' => 'Panjang', 'lat' => -5.4750, 'lng' => 105.3125, 'rainfall' => 168, 'risk' => 'high'],
            ['id' => 5, 'name' => 'Tanjung Karang Barat', 'lat' => -5.4150, 'lng' => 105.2450, 'rainfall' => 128, 'risk' => 'medium'],
            ['id' => 6, 'name' => 'Tanjung Karang Pusat', 'lat' => -5.4250, 'lng' => 105.2550, 'rainfall' => 95, 'risk' => 'low'],
            ['id' => 7, 'name' => 'Tanjung Karang Timur', 'lat' => -5.4350, 'lng' => 105.2650, 'rainfall' => 112, 'risk' => 'medium'],
            ['id' => 8, 'name' => 'Kedaton', 'lat' => -5.3850, 'lng' => 105.2425, 'rainfall' => 88, 'risk' => 'low'],
            ['id' => 9, 'name' => 'Sukarame', 'lat' => -5.3650, 'lng' => 105.2900, 'rainfall' => 145, 'risk' => 'medium'],
            ['id' => 10, 'name' => 'Sukabumi', 'lat' => -5.3950, 'lng' => 105.2750, 'rainfall' => 92, 'risk' => 'low'],
            ['id' => 11, 'name' => 'Kemiling', 'lat' => -5.3750, 'lng' => 105.2250, 'rainfall' => 138, 'risk' => 'medium'],
            ['id' => 12, 'name' => 'Rajabasa', 'lat' => -5.3550, 'lng' => 105.2350, 'rainfall' => 162, 'risk' => 'high'],
            ['id' => 13, 'name' => 'Tanjung Senang', 'lat' => -5.3450, 'lng' => 105.2850, 'rainfall' => 118, 'risk' => 'medium'],
            ['id' => 14, 'name' => 'Labuhan Ratu', 'lat' => -5.4050, 'lng' => 105.2950, 'rainfall' => 154, 'risk' => 'high'],
            ['id' => 15, 'name' => 'Langkapura', 'lat' => -5.3650, 'lng' => 105.2050, 'rainfall' => 98, 'risk' => 'low'],
            ['id' => 16, 'name' => 'Kedamaian', 'lat' => -5.4150, 'lng' => 105.2750, 'rainfall' => 84, 'risk' => 'low'],
            ['id' => 17, 'name' => 'Teluk Betung Timur', 'lat' => -5.4550, 'lng' => 105.2850, 'rainfall' => 148, 'risk' => 'medium'],
            ['id' => 18, 'name' => 'Bumi Waras', 'lat' => -5.4650, 'lng' => 105.2950, 'rainfall' => 132, 'risk' => 'medium'],
            ['id' => 19, 'name' => 'Enggal', 'lat' => -5.4250, 'lng' => 105.2850, 'rainfall' => 106, 'risk' => 'low'],
            ['id' => 20, 'name' => 'Way Halim', 'lat' => -5.3950, 'lng' => 105.3050, 'rainfall' => 176, 'risk' => 'high']
        ];
    }

    private function calculateRiskLevel($kecamatanId)
    {
        $riskLevels = ['low', 'medium', 'high'];
        return $riskLevels[rand(0, 2)];
    }
}
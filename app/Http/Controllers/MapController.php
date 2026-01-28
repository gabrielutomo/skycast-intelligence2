<?php
// app/Http\Controllers/MapController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Menampilkan halaman peta utama
     */
    public function index()
    {
        return view('map.index');
    }
    
    /**
     * Halaman peta live
     */
    public function live()
    {
        return view('map.index');
    }
    
    /**
     * Mendapatkan detail kecamatan
     */
    public function getKecamatanDetail($id)
    {
        // Data kecamatan contoh
        $kecamatan = $this->getSampleKecamatan($id);
        
        if (!$kecamatan) {
            return response()->json(['error' => 'Kecamatan tidak ditemukan'], 404);
        }
        
        return response()->json($kecamatan);
    }
    
    /**
     * Street View
     */
    public function streetView($lat, $lng)
    {
        return view('map.street-view', [
            'lat' => $lat,
            'lng' => $lng
        ]);
    }
    
    /**
     * Data koordinat
     */
    public function getCoordinates(Request $request)
    {
        return response()->json([
            'success' => true,
            'lat' => -5.397,
            'lng' => 105.266,
            'address' => 'Bandar Lampung'
        ]);
    }
    
    /**
     * Data risiko banjir
     */
    public function getFloodRiskZones()
    {
        return response()->json([
            'zones' => [
                ['name' => 'Rendah', 'color' => '#10B981'],
                ['name' => 'Sedang', 'color' => '#F59E0B'],
                ['name' => 'Tinggi', 'color' => '#EF4444']
            ]
        ]);
    }
    
    /**
     * Data lokasi
     */
    public function getLocations()
    {
        return response()->json([
            'locations' => $this->getKecamatanList()
        ]);
    }
    
    /**
     * ========== HELPER METHODS ==========
     */
    
    /**
     * Contoh data kecamatan
     */
    private function getKecamatanList()
    {
        return [
            ['id' => 1, 'name' => 'Kedaton', 'lat' => -5.382, 'lng' => 105.252, 'rainfall' => 25.5],
            ['id' => 2, 'name' => 'Sukarame', 'lat' => -5.367, 'lng' => 105.299, 'rainfall' => 15.3],
            ['id' => 3, 'name' => 'Tanjungkarang Timur', 'lat' => -5.398, 'lng' => 105.277, 'rainfall' => 45.8],
            ['id' => 4, 'name' => 'Tanjungkarang Barat', 'lat' => -5.408, 'lng' => 105.244, 'rainfall' => 28.7],
        ];
    }
    
    /**
     * Contoh data kecamatan per ID
     */
    private function getSampleKecamatan($id)
    {
        $kecamatans = $this->getKecamatanList();
        
        foreach ($kecamatans as $kecamatan) {
            if ($kecamatan['id'] == $id) {
                return $kecamatan;
            }
        }
        
        return null;
    }
}
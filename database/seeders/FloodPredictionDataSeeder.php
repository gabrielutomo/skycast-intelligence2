<?php
// database/seeders/FloodPredictionDataSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FloodPredictionDataSeeder extends Seeder
{
    public function run(): void
    {
        // Data lengkap dari sheet "Lengkap" Excel lo
        $floodData = [
            // Format: [kecamatan, kelurahan, longitude, latitude, rainfall_mm, temperature_c, humidity_percent, wind_speed_kmh, water_surface_elevation_m, topography_slope_percent, land_use_type, flood_risk_percent]
            ['Rajabasa', 'Kel. Nyunyai', -5.36275, 105.2297, 140, 26, 85, 16, 10, 12, 'Urban', 80],
            ['Rajabasa', 'Kel. Rajabasa Jaya', -5.36275, 105.2297, 130, 27, 82, 15, 9, 11, 'Agricultural', 75],
            ['Teluk Betung Selatan', 'Gedung Pakuon', -5.45505, 105.25803, 150, 25, 88, 18, 12, 15, 'Urban', 85],
            ['Kedamaian', null, -5.43291, 105.27265, 120, 28, 80, 14, 8, 10, 'Agricultural', 70],
            ['Sukarame', 'Waydadi Baru', -5.40631, 105.25345, 135, 26, 84, 17, 11, 13, 'Forest', 78],
            ['Sukabumi', 'Campang Raya', -5.40273, 105.28375, 110, 29, 78, 12, 7, 9, 'Urban', 65],
            ['Panjang', 'Waylunik', -5.47791, 105.28803, 145, 25, 86, 19, 13, 16, 'Agricultural', 82],
            ['Teluk Betung Timur', 'Sukamaju', -5.45630, 105.24563, 130, 27, 83, 15, 10, 12, 'Urban', 75],
            ['Bumi Waras', 'Garuntang', -5.43487, 105.26758, 140, 26, 87, 16, 12, 14, 'Forest', 80],
            ['Rajabasa', 'Kel. Nyunyai', -5.36275, 105.2297, 125, 26, 82, 14, 9, 11, 'Urban', 70],
            ['Rajabasa', 'Kel. Rajabasa Jaya', -5.36275, 105.2297, 135, 25, 84, 17, 10, 13, 'Agricultural', 75],
            ['Teluk Betung Selatan', 'Gedung Pakuon', -5.45505, 105.25803, 145, 24, 87, 18, 11, 14, 'Urban', 85],
            ['Kedamaian', null, -5.43291, 105.27265, 120, 27, 80, 13, 8, 10, 'Agricultural', 68],
            ['Sukarame', 'Waydadi Baru', -5.40631, 105.25345, 130, 26, 83, 16, 9, 12, 'Forest', 73],
            ['Sukabumi', 'Campang Raya', -5.40273, 105.28375, 115, 28, 78, 12, 7, 9, 'Urban', 65],
            ['Panjang', 'Waylunik', -5.47791, 105.28803, 140, 25, 85, 18, 12, 14, 'Agricultural', 80],
            ['Teluk Betung Timur', 'Sukamaju', -5.45630, 105.24563, 130, 27, 82, 14, 9, 11, 'Urban', 72],
            ['Bumi Waras', 'Garuntang', -5.43487, 105.26758, 135, 26, 85, 15, 10, 13, 'Forest', 78],
            ['Rajabasa', 'Kel. Nyunyai', -5.36275, 105.2297, 140, 26, 85, 16, 11, 12, 'Urban', 78],
            ['Rajabasa', 'Kel. Rajabasa Jaya', -5.36275, 105.2297, 120, 27, 80, 13, 9, 10, 'Agricultural', 70],
            ['Teluk Betung Selatan', 'Gedung Pakuon', -5.45505, 105.25803, 155, 24, 89, 19, 12, 15, 'Urban', 90],
            ['Kedamaian', null, -5.43291, 105.27265, 125, 28, 82, 15, 8, 11, 'Agricultural', 72],
            ['Sukarame', 'Waydadi Baru', -5.40631, 105.25345, 145, 26, 86, 18, 11, 14, 'Forest', 80],
            ['Sukabumi', 'Campang Raya', -5.40273, 105.28375, 130, 29, 81, 13, 9, 12, 'Urban', 75],
            ['Panjang', 'Waylunik', -5.47791, 105.28803, 150, 25, 87, 20, 13, 16, 'Agricultural', 85],
            ['Teluk Betung Timur', 'Sukamaju', -5.45630, 105.24563, 135, 27, 83, 17, 10, 13, 'Urban', 78],
            ['Bumi Waras', 'Garuntang', -5.43487, 105.26758, 140, 26, 86, 16, 12, 14, 'Forest', 80],
        ];

        $startDate = Carbon::now()->subDays(180);
        
        foreach ($floodData as $index => $data) {
            DB::table('flood_prediction_data')->insert([
                'kecamatan' => $data[0],
                'kelurahan' => $data[1],
                'longitude' => $data[2],
                'latitude' => $data[3],
                'rainfall_mm' => $data[4],
                'temperature_c' => $data[5],
                'humidity_percent' => $data[6],
                'wind_speed_kmh' => $data[7],
                'water_surface_elevation_m' => $data[8],
                'topography_slope_percent' => $data[9],
                'land_use_type' => $data[10],
                'flood_risk_percent' => $data[11],
                'date' => $startDate->copy()->addDays($index),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Flood prediction data seeded: ' . count($floodData) . ' records');
        $this->command->info('📍 Kecamatan: Rajabasa, Teluk Betung Selatan, Kedamaian, Sukarame, Sukabumi, Panjang, Teluk Betung Timur, Bumi Waras');
    }
}
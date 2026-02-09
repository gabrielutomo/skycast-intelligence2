<?php
// database/seeders/RainfallDataSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RainfallDataSeeder extends Seeder
{
    public function run(): void
    {
        // 20 Kecamatan di Bandar Lampung (data asli)
        $kecamatans = [
            ['name' => 'Tanjung Karang Timur', 'long' => -5.417, 'lat' => 105.258],
            ['name' => 'Tanjung Karang Barat', 'long' => -5.430, 'lat' => 105.240],
            ['name' => 'Tanjung Karang Pusat', 'long' => -5.425, 'lat' => 105.262],
            ['name' => 'Kedaton', 'long' => -5.398, 'lat' => 105.257],
            ['name' => 'Sukarame', 'long' => -5.390, 'lat' => 105.270],
            ['name' => 'Sukabumi', 'long' => -5.403, 'lat' => 105.284],
            ['name' => 'Way Halim', 'long' => -5.383, 'lat' => 105.275],
            ['name' => 'Labuhan Ratu', 'long' => -5.378, 'lat' => 105.290],
            ['name' => 'Langkapura', 'long' => -5.365, 'lat' => 105.235],
            ['name' => 'Enggal', 'long' => -5.415, 'lat' => 105.265],
            ['name' => 'Kedamaian', 'long' => -5.433, 'lat' => 105.273],
            ['name' => 'Teluk Betung', 'long' => -5.450, 'lat' => 105.267],
            ['name' => 'Panjang', 'long' => -5.478, 'lat' => 105.288],
            ['name' => 'Kemiling', 'long' => -5.405, 'lat' => 105.230],
            ['name' => 'Rajabasa', 'long' => -5.363, 'lat' => 105.230],
            ['name' => 'Tanjung Senang', 'long' => -5.380, 'lat' => 105.245],
            ['name' => 'Bumi Waras', 'long' => -5.435, 'lat' => 105.268],
            ['name' => 'Teluk Betung Barat', 'long' => -5.455, 'lat' => 105.245],
            ['name' => 'Teluk Betung Timur', 'long' => -5.456, 'lat' => 105.246],
            ['name' => 'Teluk Betung Selatan', 'long' => -5.455, 'lat' => 105.258],
        ];

        $startDate = Carbon::now()->subMonths(12); // Data 1 tahun terakhir
        $totalRecords = 0;
        
        foreach ($kecamatans as $kecamatan) {
            for ($day = 0; $day < 365; $day += 7) { // Data per minggu (52 minggu)
                $tanggal = $startDate->copy()->addDays($day);
                
                // Simulasi data curah hujan musiman (musim hujan vs kemarau)
                $month = $tanggal->month;
                
                // Musim hujan: Nov-Mar (tinggi)
                if ($month >= 11 || $month <= 3) {
                    $curah_hujan = rand(100, 250) + (rand(0, 99) / 100); // 100-250 mm
                    $kelembaban = rand(80, 95) + (rand(0, 99) / 100);
                } 
                // Musim kemarau: Apr-Okt (rendah)
                else {
                    $curah_hujan = rand(20, 100) + (rand(0, 99) / 100); // 20-100 mm
                    $kelembaban = rand(65, 85) + (rand(0, 99) / 100);
                }
                
                // Data cuaca lainnya
                $suhu = rand(25, 32) + (rand(0, 99) / 100);
                $kecepatan_angin = rand(5, 20) + (rand(0, 99) / 100);
                $elevasi = rand(5, 50) + (rand(0, 99) / 100);
                $kemiringan = rand(2, 20) + (rand(0, 99) / 100);
                
                // Jenis lahan berdasarkan kecamatan
                $jenis_lahan = $this->getLandUseType($kecamatan['name']);
                
                DB::table('rainfall_data')->insert([
                    'kecamatan' => $kecamatan['name'],
                    'kelurahan' => null,
                    'longitude' => $kecamatan['long'],
                    'latitude' => $kecamatan['lat'],
                    'tanggal' => $tanggal,
                    'curah_hujan' => $curah_hujan,
                    'suhu' => $suhu,
                    'kelembaban' => $kelembaban,
                    'kecepatan_angin' => $kecepatan_angin,
                    'elevasi' => $elevasi,
                    'kemiringan' => $kemiringan,
                    'jenis_lahan' => $jenis_lahan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $totalRecords++;
            }
        }

        $this->command->info('✅ Data curah hujan Bandar Lampung berhasil di-seed!');
        $this->command->info('📍 Jumlah Kecamatan: ' . count($kecamatans));
        $this->command->info('📊 Total Records: ' . $totalRecords . ' (52 minggu × 20 kecamatan)');
        $this->command->info('📅 Periode: ' . $startDate->format('d M Y') . ' - ' . now()->format('d M Y'));
    }
    
    private function getLandUseType($kecamatan)
    {
        // Mapping kecamatan ke jenis lahan
        $urbanAreas = ['Tanjung Karang Timur', 'Tanjung Karang Barat', 'Tanjung Karang Pusat', 
                      'Enggal', 'Kedamaian', 'Teluk Betung', 'Sukabumi'];
        
        $agriculturalAreas = ['Rajabasa', 'Panjang', 'Labuhan Ratu', 'Tanjung Senang'];
        
        $forestAreas = ['Kemiling', 'Langkapura', 'Bumi Waras'];
        
        if (in_array($kecamatan, $urbanAreas)) return 'Urban';
        if (in_array($kecamatan, $agriculturalAreas)) return 'Pertanian';
        if (in_array($kecamatan, $forestAreas)) return 'Hutan';
        
        return 'Campuran';
    }
}
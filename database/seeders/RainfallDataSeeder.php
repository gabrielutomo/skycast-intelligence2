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
        DB::table('rainfall_data')->truncate();

        // 20 Kecamatan di Bandar Lampung (GPS Akurat & Konsisten)
        $kecamatans = [
            ['name' => 'Kemiling',             'lat' => -5.3872, 'lng' => 105.2139],
            ['name' => 'Langkapura',           'lat' => -5.3700, 'lng' => 105.2411],
            ['name' => 'Rajabasa',             'lat' => -5.3628, 'lng' => 105.2297],
            ['name' => 'Sukarame',             'lat' => -5.3876, 'lng' => 105.2921],
            ['name' => 'Labuhan Ratu',         'lat' => -5.3500, 'lng' => 105.2806],
            ['name' => 'Tanjung Senang',       'lat' => -5.3750, 'lng' => 105.3050],
            ['name' => 'Way Halim',            'lat' => -5.3847, 'lng' => 105.2920],
            ['name' => 'Kedamaian',            'lat' => -5.4050, 'lng' => 105.3100],
            ['name' => 'Sukabumi',             'lat' => -5.4000, 'lng' => 105.3050],
            ['name' => 'Kedaton',              'lat' => -5.3994, 'lng' => 105.2444],
            ['name' => 'Tanjung Karang Pusat', 'lat' => -5.4167, 'lng' => 105.2583],
            ['name' => 'Enggal',               'lat' => -5.4142, 'lng' => 105.2664],
            ['name' => 'Tanjung Karang Timur', 'lat' => -5.4103, 'lng' => 105.2750],
            ['name' => 'Tanjung Karang Barat', 'lat' => -5.4244, 'lng' => 105.2422],
            ['name' => 'Bumi Waras',           'lat' => -5.4349, 'lng' => 105.2676],
            ['name' => 'Teluk Betung Utara',   'lat' => -5.4400, 'lng' => 105.2556],
            ['name' => 'Teluk Betung Barat',   'lat' => -5.4550, 'lng' => 105.2511],
            ['name' => 'Teluk Betung Selatan', 'lat' => -5.4500, 'lng' => 105.2667],
            ['name' => 'Teluk Betung Timur',   'lat' => -5.4480, 'lng' => 105.2850],
            ['name' => 'Panjang',              'lat' => -5.4779, 'lng' => 105.2880],
        ];

        $startDate = Carbon::create(date('Y') - 1, 1, 1); // 1 Jan Tahun kemaren (misal 1 Jan 2025)
        $totalRecords = 0;
        
        foreach ($kecamatans as $kecamatan) {
            for ($day = 0; $day < 730; $day += 7) { // Data per minggu untuk 2 tahun (104 minggu)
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
                    'longitude' => $kecamatan['lng'],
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

        $this->command->info('Data curah hujan Bandar Lampung berhasil di-seed!');
        $this->command->info('Jumlah Kecamatan: ' . count($kecamatans));
        $this->command->info('Total Records: ' . $totalRecords . ' (52 minggu × 20 kecamatan)');
        $this->command->info('Periode: ' . $startDate->format('d M Y') . ' - ' . now()->format('d M Y'));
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
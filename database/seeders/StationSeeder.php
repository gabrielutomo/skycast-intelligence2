<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama jika ada
        DB::table('stations')->truncate();
        
        // Data stasiun cuaca di Bandar Lampung dan sekitarnya
        $stations = [
            // ================= STASIUN UTAMA BANDAR LAMPUNG =================
            [
                'name' => 'Stasiun Meteorologi Radin Inten II',
                'code' => 'TKG001',
                'latitude' => -5.240556, // Latitude Bandar Lampung
                'longitude' => 105.175833, // Longitude Bandar Lampung
                'location' => 'Bandar Lampung, Lampung',
                'elevation' => 96, // Meter di atas permukaan laut
                'description' => 'Stasiun meteorologi utama di Bandar Lampung, terletak di Bandara Radin Inten II',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Stasiun Klimatologi Bandar Lampung',
                'code' => 'TKG002',
                'latitude' => -5.397222,
                'longitude' => 105.258056,
                'location' => 'Gedong Tataan, Pesawaran, Lampung',
                'elevation' => 115,
                'description' => 'Stasiun klimatologi untuk pengamatan iklim jangka panjang di wilayah Lampung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Stasiun Geofisika Kotabumi',
                'code' => 'KOT003',
                'latitude' => -4.825000,
                'longitude' => 104.881111,
                'location' => 'Kotabumi, Lampung Utara',
                'elevation' => 45,
                'description' => 'Stasiun pengamatan geofisika dan meteorologi di Lampung Utara',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Stasiun Meteorologi Maritim Panjang',
                'code' => 'PNG004',
                'latitude' => -5.474722,
                'longitude' => 105.315278,
                'location' => 'Panjang, Bandar Lampung',
                'elevation' => 5,
                'description' => 'Stasiun meteorologi maritim untuk pengamatan cuaca laut dan pelabuhan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Stasiun Pertanian Sukadana',
                'code' => 'SKD005',
                'latitude' => -5.594444,
                'longitude' => 105.544444,
                'location' => 'Sukadana, Lampung Timur',
                'elevation' => 25,
                'description' => 'Stasiun agroklimatologi untuk kebutuhan pertanian di Lampung Timur',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // ================= STASIUN PENDAMPING =================
            [
                'name' => 'Pos Hujan Teluk Betung',
                'code' => 'TBG006',
                'latitude' => -5.450000,
                'longitude' => 105.266667,
                'location' => 'Teluk Betung, Bandar Lampung',
                'elevation' => 10,
                'description' => 'Pos pengamatan curah hujan intensif di Teluk Betung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pos Hujan Tanjung Karang',
                'code' => 'TJK007',
                'latitude' => -5.416667,
                'longitude' => 105.250000,
                'location' => 'Tanjung Karang, Bandar Lampung',
                'elevation' => 85,
                'description' => 'Pos pengamatan cuaca perkotaan di Tanjung Karang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Stasiun Khusus Way Halim',
                'code' => 'WHL008',
                'latitude' => -5.365278,
                'longitude' => 105.241111,
                'location' => 'Way Halim, Bandar Lampung',
                'elevation' => 105,
                'description' => 'Stasiun khusus pengamatan cuaca untuk penerbangan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pos Pantau Gunung Betung',
                'code' => 'GBG009',
                'latitude' => -5.466667,
                'longitude' => 105.183333,
                'location' => 'Gunung Betung, Lampung',
                'elevation' => 1200,
                'description' => 'Pos pantau cuaca pegunungan di lereng Gunung Betung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Stasiun Sungai Way Seputih',
                'code' => 'WSP010',
                'latitude' => -4.944444,
                'longitude' => 105.177778,
                'location' => 'Seputih Raman, Lampung Tengah',
                'elevation' => 35,
                'description' => 'Stasiun hidrometeorologi untuk pemantauan DAS Way Seputih',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        // Insert ke database
        DB::table('stations')->insert($stations);
        
        $this->command->info('✅ Successfully seeded 10 weather stations in Bandar Lampung and surrounding areas!');
        $this->command->info('📍 Main station: Stasiun Meteorologi Radin Inten II (TKG001)');
        $this->command->info('📍 Location: Bandar Lampung, Lampung');
        $this->command->info('📍 Coordinates: -5.240556, 105.175833');
        $this->command->info('📍 Elevation: 96 meters above sea level');
        
        // Tampilkan semua stasiun
        $this->command->table(
            ['Code', 'Name', 'Location', 'Elevation'],
            array_map(function($station) {
                return [
                    $station['code'],
                    substr($station['name'], 0, 30) . (strlen($station['name']) > 30 ? '...' : ''),
                    $station['location'],
                    $station['elevation'] . ' m'
                ];
            }, $stations)
        );
    }
}
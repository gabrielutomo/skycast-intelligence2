<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kecamatans')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $kecamatans = [
            // Data REAL dari Excel BMKG sheet "Administrative"
            [
                'kode_wilayah' => '18.71.08',
                'name' => 'Teluk Betung Barat',
                'name_en' => 'West Teluk Betung',
                'latitude' => -5.450000,
                'longitude' => 105.266667,
                'area_km2' => 18.26,
                'pop_2010' => 59396,
                'pop_2020' => 41096,
                'pop_2023' => 38527,
                'admin_centre' => 'Bakung',
                'kelurahan_count' => 5,
                'postal_codes' => '35232-35239',
                'type' => 'coastal',
                'avg_rainfall' => 280.0,
                'avg_flood_risk' => 78.0,
                'description' => 'Kawasan pesisir barat Teluk Betung, rawan banjir rob'
            ],
            [
                'kode_wilayah' => '18.71.19',
                'name' => 'Teluk Betung Timur',
                'name_en' => 'East Teluk Betung',
                'latitude' => -5.45630,
                'longitude' => 105.24563,
                'area_km2' => 10.39,
                'pop_2010' => null,
                'pop_2020' => 53874,
                'pop_2023' => 49926,
                'admin_centre' => 'Sukamaju',
                'kelurahan_count' => 6,
                'postal_codes' => '35231-35237',
                'type' => 'urban',
                'avg_rainfall' => 275.0,
                'avg_flood_risk' => 75.0,
                'description' => 'Kawasan timur Teluk Betung, pemukiman padat'
            ],
            [
                'kode_wilayah' => '18.71.07',
                'name' => 'Teluk Betung Selatan',
                'name_en' => 'South Teluk Betung',
                'latitude' => -5.45505,
                'longitude' => 105.25803,
                'area_km2' => 3.49,
                'pop_2010' => 92156,
                'pop_2020' => 42870,
                'pop_2023' => 39359,
                'admin_centre' => 'Gedong Pakuon',
                'kelurahan_count' => 6,
                'postal_codes' => '35211-35229',
                'type' => 'urban',
                'avg_rainfall' => 285.0,
                'avg_flood_risk' => 85.0,
                'description' => 'Kawasan selatan Teluk Betung, rawan genangan'
            ],
            [
                'kode_wilayah' => '18.71.20',
                'name' => 'Bumi Waras',
                'name_en' => 'Bumi Waras',
                'latitude' => -5.43487,
                'longitude' => 105.26758,
                'area_km2' => 4.52,
                'pop_2010' => null,
                'pop_2020' => 63166,
                'pop_2023' => 58169,
                'admin_centre' => 'Sukaraja',
                'kelurahan_count' => 5,
                'postal_codes' => '35224-35228',
                'type' => 'urban',
                'avg_rainfall' => 270.0,
                'avg_flood_risk' => 80.0,
                'description' => 'Kawasan pemukiman Bumi Waras'
            ],
            [
                'kode_wilayah' => '18.71.04',
                'name' => 'Panjang',
                'name_en' => 'Panjang',
                'latitude' => -5.47791,
                'longitude' => 105.28803,
                'area_km2' => 13.64,
                'pop_2010' => 63504,
                'pop_2020' => 80811,
                'pop_2023' => 74858,
                'admin_centre' => 'Karang Maritim',
                'kelurahan_count' => 8,
                'postal_codes' => '35241-35246',
                'type' => 'coastal',
                'avg_rainfall' => 265.0,
                'avg_flood_risk' => 82.0,
                'description' => 'Kawasan pelabuhan Panjang'
            ],
            [
                'kode_wilayah' => '18.71.18',
                'name' => 'Kedamaian',
                'name_en' => 'Kedamaian',
                'latitude' => -5.43291,
                'longitude' => 105.27265,
                'area_km2' => 8.34,
                'pop_2010' => null,
                'pop_2020' => 57905,
                'pop_2023' => 53457,
                'admin_centre' => 'Kedamaian',
                'kelurahan_count' => 8,
                'postal_codes' => '35122-35133',
                'type' => 'urban',
                'avg_rainfall' => 255.0,
                'avg_flood_risk' => 70.0,
                'description' => 'Kawasan perkantoran Kedamaian'
            ],
            [
                'kode_wilayah' => '18.71.10',
                'name' => 'Rajabasa',
                'name_en' => 'Rajabasa',
                'latitude' => -5.36275,
                'longitude' => 105.2297,
                'area_km2' => 12.93,
                'pop_2010' => 43257,
                'pop_2020' => 57589,
                'pop_2023' => 55958,
                'admin_centre' => 'Rajabasa Nunyai',
                'kelurahan_count' => 7,
                'postal_codes' => '35144-35145',
                'type' => 'suburban',
                'avg_rainfall' => 290.0,
                'avg_flood_risk' => 80.0,
                'description' => 'Kawasan pendidikan Rajabasa'
            ],
            [
                'kode_wilayah' => '18.71.02',
                'name' => 'Sukarame',
                'name_en' => 'Sukarame',
                'latitude' => -5.3876,
                'longitude' => 105.2921,
                'area_km2' => 10.92,
                'pop_2010' => 70761,
                'pop_2020' => 67725,
                'pop_2023' => 67138,
                'admin_centre' => 'Sukarame',
                'kelurahan_count' => 6,
                'postal_codes' => '35131',
                'type' => 'suburban',
                'avg_rainfall' => 275.0,
                'avg_flood_risk' => 78.0,
                'description' => 'Kawasan pemukiman Sukarame'
            ],
            [
                'kode_wilayah' => '18.71.12',
                'name' => 'Sukabumi',
                'name_en' => 'Sukabumi',
                'latitude' => -5.40273,
                'longitude' => 105.28375,
                'area_km2' => 25.04,
                'pop_2010' => 63598,
                'pop_2020' => 75870,
                'pop_2023' => 73178,
                'admin_centre' => 'Sukabumi',
                'kelurahan_count' => 7,
                'postal_codes' => '35122-35245',
                'type' => 'mixed',
                'avg_rainfall' => 260.0,
                'avg_flood_risk' => 65.0,
                'description' => 'Kawasan campuran Sukabumi'
            ],
        ];

        DB::table('kecamatans')->insert($kecamatans);
        
        $this->command->info('✅ Data REAL kecamatan Bandar Lampung berhasil diimport!');
        $this->command->info('📊 Total: ' . count($kecamatans) . ' kecamatan');
        $this->command->info('📍 Sumber data: BMKG Geo-Spatial Dataset');
    }
}
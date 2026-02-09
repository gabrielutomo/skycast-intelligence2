<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataFebruari2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-02-01', 'tn' => 26.2, 'tx' => 31.6, 'tavg' => 28.6, 'rh_avg' => 78, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 6, 'ddd_x' => 315, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-02', 'tn' => 26.6, 'tx' => 31.2, 'tavg' => 29.0, 'rh_avg' => 78, 'rr' => 0, 'ss' => 1.0, 'ff_x' => 4, 'ddd_x' => 50, 'ff_avg' => 2, 'ddd_car' => 'NW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-03', 'tn' => 26.4, 'tx' => 31.4, 'tavg' => 28.2, 'rh_avg' => 81, 'rr' => 0, 'ss' => 2.0, 'ff_x' => 3, 'ddd_x' => 300, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-04', 'tn' => 26.2, 'tx' => 32.8, 'tavg' => 27.5, 'rh_avg' => 85, 'rr' => null, 'ss' => 0.0, 'ff_x' => 4, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-05', 'tn' => 24.8, 'tx' => 32.2, 'tavg' => 28.1, 'rh_avg' => 78, 'rr' => 59.5, 'ss' => 3.0, 'ff_x' => 4, 'ddd_x' => 60, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-06', 'tn' => 26.0, 'tx' => 31.4, 'tavg' => 28.3, 'rh_avg' => 76, 'rr' => 0, 'ss' => 4.4, 'ff_x' => 3, 'ddd_x' => 290, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-07', 'tn' => 25.8, 'tx' => 33.0, 'tavg' => 28.0, 'rh_avg' => 79, 'rr' => 3.0, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 340, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-08', 'tn' => 25.0, 'tx' => 33.6, 'tavg' => 27.2, 'rh_avg' => 86, 'rr' => 26.6, 'ss' => 7.2, 'ff_x' => 4, 'ddd_x' => 330, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-09', 'tn' => 25.0, 'tx' => 33.2, 'tavg' => 28.2, 'rh_avg' => 82, 'rr' => 50.8, 'ss' => 4.7, 'ff_x' => 4, 'ddd_x' => 310, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-10', 'tn' => 25.4, 'tx' => 32.3, 'tavg' => 28.6, 'rh_avg' => 77, 'rr' => 8.0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 320, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-11', 'tn' => 26.6, 'tx' => 33.5, 'tavg' => 29.6, 'rh_avg' => 78, 'rr' => 0, 'ss' => 2.0, 'ff_x' => 8, 'ddd_x' => 270, 'ff_avg' => 2, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-12', 'tn' => 25.2, 'tx' => 33.4, 'tavg' => 29.0, 'rh_avg' => 78, 'rr' => 0, 'ss' => 3.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-13', 'tn' => 25.8, 'tx' => 33.8, 'tavg' => 29.4, 'rh_avg' => 81, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 220, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-14', 'tn' => 26.2, 'tx' => 33.6, 'tavg' => 28.9, 'rh_avg' => 83, 'rr' => 1.5, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-15', 'tn' => 25.8, 'tx' => 33.0, 'tavg' => 27.8, 'rh_avg' => 83, 'rr' => 0, 'ss' => 3.8, 'ff_x' => 5, 'ddd_x' => 260, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-16', 'tn' => 25.6, 'tx' => 32.8, 'tavg' => 28.5, 'rh_avg' => 79, 'rr' => 1.6, 'ss' => 3.2, 'ff_x' => 2, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-17', 'tn' => 26.0, 'tx' => 33.8, 'tavg' => 27.8, 'rh_avg' => 86, 'rr' => 3.5, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 300, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-18', 'tn' => 24.8, 'tx' => 31.4, 'tavg' => 26.4, 'rh_avg' => 90, 'rr' => 3.4, 'ss' => 1.0, 'ff_x' => 4, 'ddd_x' => 270, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-19', 'tn' => 25.0, 'tx' => 33.6, 'tavg' => 26.6, 'rh_avg' => 88, 'rr' => 13.7, 'ss' => 2.5, 'ff_x' => 4, 'ddd_x' => 290, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-20', 'tn' => 24.2, 'tx' => 33.8, 'tavg' => 26.9, 'rh_avg' => 85, 'rr' => 1.2, 'ss' => 3.4, 'ff_x' => 5, 'ddd_x' => 310, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-21', 'tn' => 24.4, 'tx' => 31.0, 'tavg' => 27.5, 'rh_avg' => 86, 'rr' => 5.7, 'ss' => 6.1, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-22', 'tn' => 24.0, 'tx' => 31.2, 'tavg' => 26.5, 'rh_avg' => 89, 'rr' => 99.0, 'ss' => 3.0, 'ff_x' => 5, 'ddd_x' => 40, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-23', 'tn' => 24.2, 'tx' => 30.6, 'tavg' => 26.8, 'rh_avg' => 89, 'rr' => 21.0, 'ss' => 1.0, 'ff_x' => 4, 'ddd_x' => 290, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-24', 'tn' => 24.8, 'tx' => 30.6, 'tavg' => 26.9, 'rh_avg' => 87, 'rr' => 9.8, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 260, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-25', 'tn' => 24.8, 'tx' => 32.2, 'tavg' => 27.7, 'rh_avg' => 83, 'rr' => 0.7, 'ss' => 2.5, 'ff_x' => 4, 'ddd_x' => 30, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-26', 'tn' => 24.9, 'tx' => 31.4, 'tavg' => 27.9, 'rh_avg' => 81, 'rr' => 4.8, 'ss' => 8.0, 'ff_x' => 6, 'ddd_x' => 221, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-27', 'tn' => 26.0, 'tx' => 32.6, 'tavg' => 27.9, 'rh_avg' => 84, 'rr' => null, 'ss' => 0.5, 'ff_x' => 5, 'ddd_x' => 40, 'ff_avg' => 2, 'ddd_car' => 'NW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-02-28', 'tn' => 25.0, 'tx' => 34.4, 'tavg' => 29.0, 'rh_avg' => 79, 'rr' => 9.2, 'ss' => 1.0, 'ff_x' => 4, 'ddd_x' => 310, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Februari 2025 berhasil disimpan!');
    }
}
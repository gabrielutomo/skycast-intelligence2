<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataMei2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-05-01', 'tn' => 25.6, 'tx' => 34.0, 'tavg' => 29.2, 'rh_avg' => 83, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-02', 'tn' => 26.2, 'tx' => 34.0, 'tavg' => 30.6, 'rh_avg' => 73, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 130, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-03', 'tn' => 27.8, 'tx' => 35.0, 'tavg' => 30.1, 'rh_avg' => 82, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 190, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-04', 'tn' => 27.1, 'tx' => 34.4, 'tavg' => 30.0, 'rh_avg' => 74, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-05', 'tn' => 27.6, 'tx' => 34.4, 'tavg' => 30.1, 'rh_avg' => 86, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-06', 'tn' => 27.0, 'tx' => 35.4, 'tavg' => 30.4, 'rh_avg' => 77, 'rr' => 0, 'ss' => 5.8, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-07', 'tn' => 26.8, 'tx' => 34.0, 'tavg' => 29.9, 'rh_avg' => 85, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-08', 'tn' => 26.6, 'tx' => 33.5, 'tavg' => 29.0, 'rh_avg' => 82, 'rr' => 0, 'ss' => 6.4, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-09', 'tn' => 26.6, 'tx' => 34.8, 'tavg' => 30.0, 'rh_avg' => 79, 'rr' => 0, 'ss' => 6.4, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-10', 'tn' => 27.4, 'tx' => 35.6, 'tavg' => 30.6, 'rh_avg' => 81, 'rr' => 0, 'ss' => 8.0, 'ff_x' => null, 'ddd_x' => null, 'ff_avg' => null, 'ddd_car' => null, 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-11', 'tn' => 27.8, 'tx' => 34.2, 'tavg' => 30.2, 'rh_avg' => 78, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-12', 'tn' => 26.0, 'tx' => 34.4, 'tavg' => 29.3, 'rh_avg' => 83, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-13', 'tn' => 25.8, 'tx' => 33.0, 'tavg' => 27.8, 'rh_avg' => 82, 'rr' => 18.2, 'ss' => 3.8, 'ff_x' => 4, 'ddd_x' => 290, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-14', 'tn' => 24.7, 'tx' => 31.0, 'tavg' => 27.5, 'rh_avg' => 89, 'rr' => 47.5, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 280, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-15', 'tn' => 26.0, 'tx' => 32.6, 'tavg' => 28.5, 'rh_avg' => 86, 'rr' => 6.3, 'ss' => 0.7, 'ff_x' => 2, 'ddd_x' => 285, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-16', 'tn' => 26.2, 'tx' => 32.6, 'tavg' => 29.0, 'rh_avg' => 81, 'rr' => 0, 'ss' => 2.5, 'ff_x' => 4, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-17', 'tn' => 26.0, 'tx' => 33.2, 'tavg' => 29.1, 'rh_avg' => 85, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-18', 'tn' => 26.2, 'tx' => 33.5, 'tavg' => 28.7, 'rh_avg' => 81, 'rr' => 0, 'ss' => 7.2, 'ff_x' => 3, 'ddd_x' => 159, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-19', 'tn' => 25.6, 'tx' => 33.5, 'tavg' => 28.9, 'rh_avg' => 82, 'rr' => 0, 'ss' => 5.0, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-20', 'tn' => 25.9, 'tx' => 34.4, 'tavg' => 30.2, 'rh_avg' => 86, 'rr' => 3.0, 'ss' => 4.8, 'ff_x' => 4, 'ddd_x' => 130, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-21', 'tn' => 27.3, 'tx' => 33.4, 'tavg' => 28.7, 'rh_avg' => 79, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-22', 'tn' => 25.4, 'tx' => 29.8, 'tavg' => 27.3, 'rh_avg' => 92, 'rr' => 39.7, 'ss' => 2.6, 'ff_x' => 3, 'ddd_x' => 190, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-23', 'tn' => 25.6, 'tx' => 28.8, 'tavg' => 27.1, 'rh_avg' => 89, 'rr' => 9.6, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 110, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-24', 'tn' => 25.3, 'tx' => 32.1, 'tavg' => 28.4, 'rh_avg' => 79, 'rr' => 0.8, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-25', 'tn' => 26.0, 'tx' => 32.8, 'tavg' => 28.7, 'rh_avg' => 89, 'rr' => 0, 'ss' => 2.5, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-26', 'tn' => 25.0, 'tx' => 31.4, 'tavg' => 27.7, 'rh_avg' => 88, 'rr' => 36.2, 'ss' => 1.5, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-27', 'tn' => 25.4, 'tx' => 33.2, 'tavg' => 28.8, 'rh_avg' => 85, 'rr' => 0.9, 'ss' => 0.7, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-28', 'tn' => 26.4, 'tx' => 33.2, 'tavg' => 29.0, 'rh_avg' => 85, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-29', 'tn' => 26.6, 'tx' => 32.8, 'tavg' => 29.7, 'rh_avg' => 82, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 162, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-30', 'tn' => 28.2, 'tx' => 33.6, 'tavg' => 30.0, 'rh_avg' => 85, 'rr' => 0.2, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-05-31', 'tn' => 26.8, 'tx' => 33.0, 'tavg' => 29.5, 'rh_avg' => 84, 'rr' => 0.5, 'ss' => 6.8, 'ff_x' => 4, 'ddd_x' => 120, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Mei 2025 berhasil disimpan!');
    }
}
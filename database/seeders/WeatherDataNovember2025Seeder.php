<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataNovember2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-11-01', 'tn' => 26.9, 'tx' => 34.0, 'tavg' => 29.8, 'rh_avg' => 80, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 160, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-02', 'tn' => 27.8, 'tx' => 35.1, 'tavg' => 30.5, 'rh_avg' => 78, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-03', 'tn' => 27.8, 'tx' => 35.0, 'tavg' => 30.1, 'rh_avg' => 75, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-04', 'tn' => 27.4, 'tx' => 33.0, 'tavg' => 28.6, 'rh_avg' => 87, 'rr' => 0.6, 'ss' => 4.3, 'ff_x' => 3, 'ddd_x' => 287, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-05', 'tn' => 25.4, 'tx' => 32.6, 'tavg' => 28.0, 'rh_avg' => 86, 'rr' => 2.3, 'ss' => 2.5, 'ff_x' => 2, 'ddd_x' => 70, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-06', 'tn' => 24.6, 'tx' => 34.5, 'tavg' => 29.3, 'rh_avg' => 80, 'rr' => 36.2, 'ss' => 3.2, 'ff_x' => 2, 'ddd_x' => 240, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-07', 'tn' => 27.2, 'tx' => 35.0, 'tavg' => 30.3, 'rh_avg' => 77, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-08', 'tn' => 26.0, 'tx' => 32.7, 'tavg' => 28.9, 'rh_avg' => 75, 'rr' => 0, 'ss' => 5.0, 'ff_x' => 2, 'ddd_x' => 165, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-09', 'tn' => 26.6, 'tx' => 35.0, 'tavg' => 29.6, 'rh_avg' => 79, 'rr' => 0.2, 'ss' => 0.7, 'ff_x' => 3, 'ddd_x' => 51, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-10', 'tn' => 26.5, 'tx' => 32.3, 'tavg' => 28.9, 'rh_avg' => 78, 'rr' => 0.6, 'ss' => 4.0, 'ff_x' => 2, 'ddd_x' => 181, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-11', 'tn' => 25.6, 'tx' => 32.0, 'tavg' => 28.2, 'rh_avg' => 86, 'rr' => 2.5, 'ss' => 7.7, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-12', 'tn' => 25.2, 'tx' => 34.7, 'tavg' => 28.8, 'rh_avg' => 84, 'rr' => 2.6, 'ss' => 1.8, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-13', 'tn' => 25.7, 'tx' => 32.9, 'tavg' => 28.8, 'rh_avg' => 76, 'rr' => 0, 'ss' => 5.0, 'ff_x' => 3, 'ddd_x' => 193, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-14', 'tn' => 25.6, 'tx' => 32.2, 'tavg' => 27.8, 'rh_avg' => 86, 'rr' => 1.0, 'ss' => 0.3, 'ff_x' => 2, 'ddd_x' => 153, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-15', 'tn' => 25.4, 'tx' => 31.2, 'tavg' => 27.9, 'rh_avg' => 83, 'rr' => 10.8, 'ss' => 2.0, 'ff_x' => 3, 'ddd_x' => 48, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-16', 'tn' => 25.8, 'tx' => 34.6, 'tavg' => 28.1, 'rh_avg' => 88, 'rr' => 3.4, 'ss' => 5.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-17', 'tn' => 25.8, 'tx' => 34.1, 'tavg' => 28.1, 'rh_avg' => 85, 'rr' => 6.8, 'ss' => 2.9, 'ff_x' => 4, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-18', 'tn' => 25.0, 'tx' => 28.9, 'tavg' => 26.5, 'rh_avg' => 89, 'rr' => 5.4, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 58, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-19', 'tn' => 25.2, 'tx' => 32.0, 'tavg' => 27.3, 'rh_avg' => 92, 'rr' => 8.8, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 172, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-20', 'tn' => 25.0, 'tx' => 33.1, 'tavg' => 27.8, 'rh_avg' => 87, 'rr' => 4.6, 'ss' => 3.0, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-21', 'tn' => 26.3, 'tx' => 32.5, 'tavg' => 28.5, 'rh_avg' => 85, 'rr' => 0, 'ss' => 2.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-22', 'tn' => 26.4, 'tx' => 30.9, 'tavg' => 27.7, 'rh_avg' => 83, 'rr' => 0.2, 'ss' => 6.4, 'ff_x' => 2, 'ddd_x' => 154, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-23', 'tn' => 25.6, 'tx' => 33.1, 'tavg' => 28.6, 'rh_avg' => 84, 'rr' => 1.2, 'ss' => 1.5, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-24', 'tn' => 26.6, 'tx' => 33.8, 'tavg' => 29.1, 'rh_avg' => 82, 'rr' => 0.2, 'ss' => 4.2, 'ff_x' => 4, 'ddd_x' => 210, 'ff_avg' => 3, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-25', 'tn' => 27.3, 'tx' => 33.3, 'tavg' => 29.6, 'rh_avg' => 77, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-26', 'tn' => 26.6, 'tx' => 33.1, 'tavg' => 28.7, 'rh_avg' => 84, 'rr' => 0, 'ss' => 5.5, 'ff_x' => 5, 'ddd_x' => 160, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-27', 'tn' => 26.8, 'tx' => 33.0, 'tavg' => 29.0, 'rh_avg' => 83, 'rr' => 0, 'ss' => 2.6, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-28', 'tn' => 26.6, 'tx' => 30.9, 'tavg' => 28.2, 'rh_avg' => 77, 'rr' => 0.4, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 202, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-29', 'tn' => 26.4, 'tx' => 33.6, 'tavg' => 29.1, 'rh_avg' => 83, 'rr' => 0, 'ss' => 2.4, 'ff_x' => 4, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-11-30', 'tn' => 26.7, 'tx' => 34.6, 'tavg' => 30.1, 'rh_avg' => 78, 'rr' => 0, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim November 2025 berhasil disimpan!');
    }
}
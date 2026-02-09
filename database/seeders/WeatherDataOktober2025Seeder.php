<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataOktober2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-10-01', 'tn' => 24.6, 'tx' => 31.9, 'tavg' => 26.9, 'rh_avg' => 86, 'rr' => 20.7, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 41, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-02', 'tn' => 24.8, 'tx' => 30.8, 'tavg' => 26.2, 'rh_avg' => 89, 'rr' => 7.1, 'ss' => 2.8, 'ff_x' => 4, 'ddd_x' => 60, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-03', 'tn' => 25.0, 'tx' => 33.3, 'tavg' => 29.0, 'rh_avg' => 82, 'rr' => 1.4, 'ss' => 1.0, 'ff_x' => 2, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-04', 'tn' => 26.8, 'tx' => 33.6, 'tavg' => 29.9, 'rh_avg' => 74, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-05', 'tn' => 27.8, 'tx' => 34.1, 'tavg' => 29.8, 'rh_avg' => 80, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 154, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-06', 'tn' => 27.8, 'tx' => 33.2, 'tavg' => 30.1, 'rh_avg' => 79, 'rr' => 0, 'ss' => 7.5, 'ff_x' => 4, 'ddd_x' => 80, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-07', 'tn' => 23.4, 'tx' => 29.5, 'tavg' => 24.5, 'rh_avg' => 95, 'rr' => 36.0, 'ss' => 6.2, 'ff_x' => 2, 'ddd_x' => 210, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-08', 'tn' => 23.7, 'tx' => 32.7, 'tavg' => 27.9, 'rh_avg' => 86, 'rr' => 18.4, 'ss' => 3.1, 'ff_x' => 6, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-09', 'tn' => 26.7, 'tx' => 33.8, 'tavg' => 29.5, 'rh_avg' => 79, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 152, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-10', 'tn' => 26.4, 'tx' => 34.1, 'tavg' => 29.3, 'rh_avg' => 85, 'rr' => 0, 'ss' => 7.8, 'ff_x' => 2, 'ddd_x' => 157, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-11', 'tn' => 25.6, 'tx' => 34.1, 'tavg' => 29.2, 'rh_avg' => 83, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 2, 'ddd_x' => 172, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-12', 'tn' => 25.8, 'tx' => 33.6, 'tavg' => 29.2, 'rh_avg' => 83, 'rr' => 0, 'ss' => 6.9, 'ff_x' => 2, 'ddd_x' => 190, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-13', 'tn' => 26.2, 'tx' => 31.4, 'tavg' => 27.7, 'rh_avg' => 90, 'rr' => 0, 'ss' => 5.6, 'ff_x' => 2, 'ddd_x' => 64, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-14', 'tn' => 25.8, 'tx' => 32.3, 'tavg' => 27.9, 'rh_avg' => 83, 'rr' => 7.0, 'ss' => 3.8, 'ff_x' => 2, 'ddd_x' => 88, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-15', 'tn' => 26.0, 'tx' => 35.0, 'tavg' => 29.5, 'rh_avg' => 83, 'rr' => 1.0, 'ss' => 3.7, 'ff_x' => 4, 'ddd_x' => 60, 'ff_avg' => 1, 'ddd_car' => 'NE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-16', 'tn' => 26.6, 'tx' => 33.0, 'tavg' => 29.0, 'rh_avg' => 81, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 89, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-17', 'tn' => 25.6, 'tx' => 34.9, 'tavg' => 29.3, 'rh_avg' => 87, 'rr' => 0.2, 'ss' => 2.0, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-18', 'tn' => 26.4, 'tx' => 33.7, 'tavg' => 29.2, 'rh_avg' => 87, 'rr' => 0.2, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 163, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-19', 'tn' => 26.4, 'tx' => 33.7, 'tavg' => 29.4, 'rh_avg' => 82, 'rr' => 13.4, 'ss' => 6.5, 'ff_x' => 2, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-20', 'tn' => 26.2, 'tx' => 33.8, 'tavg' => 29.0, 'rh_avg' => 86, 'rr' => 2.8, 'ss' => 6.3, 'ff_x' => 4, 'ddd_x' => 100, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-21', 'tn' => 26.3, 'tx' => 34.0, 'tavg' => 28.9, 'rh_avg' => 84, 'rr' => 0.2, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 58, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-22', 'tn' => 25.5, 'tx' => 33.2, 'tavg' => 27.3, 'rh_avg' => 89, 'rr' => 0.2, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-23', 'tn' => 24.8, 'tx' => 32.8, 'tavg' => 29.1, 'rh_avg' => 80, 'rr' => 45.6, 'ss' => 5.3, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-24', 'tn' => 25.8, 'tx' => 32.5, 'tavg' => 28.6, 'rh_avg' => 80, 'rr' => 4.4, 'ss' => 1.0, 'ff_x' => 3, 'ddd_x' => 186, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-25', 'tn' => 25.8, 'tx' => 33.6, 'tavg' => 29.2, 'rh_avg' => 85, 'rr' => 16.7, 'ss' => 6.8, 'ff_x' => 4, 'ddd_x' => 200, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-26', 'tn' => 27.4, 'tx' => 32.2, 'tavg' => 29.1, 'rh_avg' => 79, 'rr' => 0, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 199, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-27', 'tn' => 26.8, 'tx' => 33.9, 'tavg' => 29.8, 'rh_avg' => 80, 'rr' => 0, 'ss' => 3.5, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-28', 'tn' => 26.4, 'tx' => 29.2, 'tavg' => 27.3, 'rh_avg' => 85, 'rr' => 0, 'ss' => 7.0, 'ff_x' => 3, 'ddd_x' => 184, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-29', 'tn' => 26.3, 'tx' => 33.6, 'tavg' => 29.5, 'rh_avg' => 77, 'rr' => 0.4, 'ss' => 1.0, 'ff_x' => 3, 'ddd_x' => 146, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-30', 'tn' => 26.8, 'tx' => 33.6, 'tavg' => 29.8, 'rh_avg' => 83, 'rr' => 0, 'ss' => 6.8, 'ff_x' => 4, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-10-31', 'tn' => 27.4, 'tx' => 34.1, 'tavg' => 30.2, 'rh_avg' => 81, 'rr' => 0, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 153, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Oktober 2025 berhasil disimpan!');
    }
}
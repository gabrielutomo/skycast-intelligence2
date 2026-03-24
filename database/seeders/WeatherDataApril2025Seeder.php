<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataApril2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-04-01', 'tn' => 25.4, 'tx' => 34.0, 'tavg' => 27.4, 'rh_avg' => 87, 'rr' => 17.2, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-02', 'tn' => 24.9, 'tx' => 31.4, 'tavg' => 26.2, 'rh_avg' => 87, 'rr' => 8.4, 'ss' => 3.2, 'ff_x' => 3, 'ddd_x' => 192, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-03', 'tn' => 24.2, 'tx' => 30.9, 'tavg' => 27.2, 'rh_avg' => 82, 'rr' => 29.1, 'ss' => 2.0, 'ff_x' => 2, 'ddd_x' => 47, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-04', 'tn' => 25.0, 'tx' => 31.8, 'tavg' => 27.5, 'rh_avg' => 86, 'rr' => null, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 290, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-05', 'tn' => 25.2, 'tx' => 32.5, 'tavg' => 27.9, 'rh_avg' => 76, 'rr' => 2.2, 'ss' => 0.2, 'ff_x' => 2, 'ddd_x' => 159, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-06', 'tn' => 25.6, 'tx' => 32.2, 'tavg' => 27.7, 'rh_avg' => 85, 'rr' => 4.4, 'ss' => 2.6, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-07', 'tn' => 26.1, 'tx' => 34.0, 'tavg' => 29.3, 'rh_avg' => 82, 'rr' => 3.0, 'ss' => 3.2, 'ff_x' => 2, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-08', 'tn' => 26.6, 'tx' => 34.0, 'tavg' => 29.7, 'rh_avg' => 80, 'rr' => 3.8, 'ss' => 6.3, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-09', 'tn' => 27.2, 'tx' => 34.0, 'tavg' => 29.4, 'rh_avg' => 72, 'rr' => 0, 'ss' => 7.2, 'ff_x' => 2, 'ddd_x' => 90, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-10', 'tn' => 26.4, 'tx' => 34.6, 'tavg' => 28.6, 'rh_avg' => 79, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 5, 'ddd_x' => 120, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-11', 'tn' => 26.8, 'tx' => 31.4, 'tavg' => 28.6, 'rh_avg' => 78, 'rr' => 7.6, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 140, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-12', 'tn' => 26.4, 'tx' => 31.7, 'tavg' => 27.8, 'rh_avg' => 83, 'rr' => 0, 'ss' => 2.5, 'ff_x' => 2, 'ddd_x' => 60, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-13', 'tn' => 25.7, 'tx' => 33.0, 'tavg' => 27.3, 'rh_avg' => 86, 'rr' => 0.4, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 159, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-14', 'tn' => 24.6, 'tx' => 33.4, 'tavg' => 28.8, 'rh_avg' => 84, 'rr' => 21.6, 'ss' => 2.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-15', 'tn' => 24.8, 'tx' => 31.6, 'tavg' => 27.8, 'rh_avg' => 75, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-16', 'tn' => 26.0, 'tx' => 30.1, 'tavg' => 27.7, 'rh_avg' => 84, 'rr' => 2.0, 'ss' => 2.0, 'ff_x' => 2, 'ddd_x' => 190, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-17', 'tn' => 26.4, 'tx' => 31.2, 'tavg' => 28.3, 'rh_avg' => 78, 'rr' => 0.2, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 280, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-18', 'tn' => 26.6, 'tx' => 33.4, 'tavg' => 28.6, 'rh_avg' => 79, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 81, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-19', 'tn' => 24.6, 'tx' => 34.5, 'tavg' => 28.6, 'rh_avg' => 78, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 159, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-20', 'tn' => 24.8, 'tx' => 32.2, 'tavg' => 27.8, 'rh_avg' => 88, 'rr' => 0, 'ss' => 7.0, 'ff_x' => 3, 'ddd_x' => 310, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-21', 'tn' => 24.0, 'tx' => 28.6, 'tavg' => 25.8, 'rh_avg' => 92, 'rr' => 39.5, 'ss' => 4.5, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-22', 'tn' => 23.6, 'tx' => 32.8, 'tavg' => 28.2, 'rh_avg' => 86, 'rr' => 10.8, 'ss' => 0.6, 'ff_x' => 4, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-23', 'tn' => 25.8, 'tx' => 30.0, 'tavg' => 27.4, 'rh_avg' => 79, 'rr' => 1.0, 'ss' => 5.3, 'ff_x' => 4, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-24', 'tn' => 25.3, 'tx' => 34.2, 'tavg' => 29.1, 'rh_avg' => 71, 'rr' => 0, 'ss' => 3.1, 'ff_x' => 4, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-25', 'tn' => 26.6, 'tx' => 35.0, 'tavg' => 29.5, 'rh_avg' => 78, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-26', 'tn' => 27.6, 'tx' => 33.8, 'tavg' => 29.6, 'rh_avg' => 84, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 6, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-27', 'tn' => 27.5, 'tx' => 33.6, 'tavg' => 29.9, 'rh_avg' => 75, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 110, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-28', 'tn' => 27.4, 'tx' => 34.2, 'tavg' => 30.3, 'rh_avg' => 76, 'rr' => 0.8, 'ss' => 6.6, 'ff_x' => 4, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-29', 'tn' => 26.7, 'tx' => 34.4, 'tavg' => 30.1, 'rh_avg' => 75, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-04-30', 'tn' => 26.2, 'tx' => 34.4, 'tavg' => 29.6, 'rh_avg' => 70, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 60, 'ff_avg' => 1, 'ddd_car' => 'E', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim April 2025 berhasil disimpan!');
    }
}
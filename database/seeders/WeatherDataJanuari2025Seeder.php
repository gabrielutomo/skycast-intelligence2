<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataJanuari2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-01-01', 'tn' => 26.0, 'tx' => 30.2, 'tavg' => 28.1, 'rh_avg' => 82, 'rr' => 0, 'ss' => 6.7, 'ff_x' => 3, 'ddd_x' => 300, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-02', 'tn' => 25.4, 'tx' => 34.6, 'tavg' => 29.0, 'rh_avg' => 80, 'rr' => 0, 'ss' => 0.1, 'ff_x' => 4, 'ddd_x' => 280, 'ff_avg' => 2, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-03', 'tn' => 25.8, 'tx' => 35.0, 'tavg' => 29.1, 'rh_avg' => 72, 'rr' => 0, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 240, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-04', 'tn' => 25.8, 'tx' => 33.4, 'tavg' => 29.1, 'rh_avg' => 79, 'rr' => 0, 'ss' => 6.5, 'ff_x' => 2, 'ddd_x' => 170, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-05', 'tn' => 25.4, 'tx' => 33.0, 'tavg' => 28.8, 'rh_avg' => 79, 'rr' => 0, 'ss' => 3.2, 'ff_x' => 5, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-06', 'tn' => 25.6, 'tx' => 29.4, 'tavg' => 26.8, 'rh_avg' => 85, 'rr' => 0, 'ss' => 5.1, 'ff_x' => 3, 'ddd_x' => 310, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-07', 'tn' => 25.2, 'tx' => 30.6, 'tavg' => 27.5, 'rh_avg' => 85, 'rr' => 7.0, 'ss' => 1.4, 'ff_x' => 3, 'ddd_x' => 300, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-08', 'tn' => 25.0, 'tx' => 32.6, 'tavg' => 28.3, 'rh_avg' => 78, 'rr' => 28.5, 'ss' => 3.0, 'ff_x' => 3, 'ddd_x' => 230, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-09', 'tn' => 24.4, 'tx' => 28.2, 'tavg' => 26.1, 'rh_avg' => 89, 'rr' => 20.1, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 240, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-10', 'tn' => 24.6, 'tx' => 33.7, 'tavg' => 28.4, 'rh_avg' => 82, 'rr' => 2.3, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-11', 'tn' => 25.4, 'tx' => 32.2, 'tavg' => 27.7, 'rh_avg' => 84, 'rr' => 0.8, 'ss' => 5.6, 'ff_x' => 6, 'ddd_x' => 270, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-12', 'tn' => 25.2, 'tx' => 30.4, 'tavg' => 27.1, 'rh_avg' => 86, 'rr' => 36.0, 'ss' => 3.5, 'ff_x' => 3, 'ddd_x' => 140, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-13', 'tn' => 25.6, 'tx' => 33.4, 'tavg' => 27.7, 'rh_avg' => 83, 'rr' => 3.3, 'ss' => 3.0, 'ff_x' => 3, 'ddd_x' => 290, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-14', 'tn' => 25.8, 'tx' => 29.8, 'tavg' => 26.2, 'rh_avg' => 91, 'rr' => null, 'ss' => 4.3, 'ff_x' => 3, 'ddd_x' => 250, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-15', 'tn' => 24.6, 'tx' => 33.2, 'tavg' => 27.2, 'rh_avg' => 85, 'rr' => 71.2, 'ss' => 0.2, 'ff_x' => 2, 'ddd_x' => 140, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-16', 'tn' => 25.6, 'tx' => 31.6, 'tavg' => 27.9, 'rh_avg' => 85, 'rr' => 72.0, 'ss' => 3.5, 'ff_x' => 4, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-17', 'tn' => 25.2, 'tx' => 30.6, 'tavg' => 26.6, 'rh_avg' => 88, 'rr' => 4.0, 'ss' => 0.4, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-18', 'tn' => 24.5, 'tx' => 31.8, 'tavg' => 27.2, 'rh_avg' => 88, 'rr' => 125.2, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-19', 'tn' => 24.8, 'tx' => 33.8, 'tavg' => 27.7, 'rh_avg' => 85, 'rr' => 130.5, 'ss' => 4.5, 'ff_x' => 4, 'ddd_x' => 235, 'ff_avg' => 2, 'ddd_car' => 'SW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-20', 'tn' => 24.8, 'tx' => 30.4, 'tavg' => 27.1, 'rh_avg' => 86, 'rr' => 39.6, 'ss' => 6.1, 'ff_x' => 5, 'ddd_x' => 300, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-21', 'tn' => 25.2, 'tx' => 31.9, 'tavg' => 27.6, 'rh_avg' => 85, 'rr' => 0.4, 'ss' => 0.1, 'ff_x' => 6, 'ddd_x' => 300, 'ff_avg' => 2, 'ddd_car' => 'NW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-22', 'tn' => 24.6, 'tx' => 31.0, 'tavg' => 27.2, 'rh_avg' => 85, 'rr' => 10.4, 'ss' => 6.5, 'ff_x' => 4, 'ddd_x' => 320, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-23', 'tn' => 24.6, 'tx' => 31.0, 'tavg' => 27.5, 'rh_avg' => 82, 'rr' => 0.5, 'ss' => 0.0, 'ff_x' => 4, 'ddd_x' => 315, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-24', 'tn' => 24.6, 'tx' => 31.2, 'tavg' => 26.6, 'rh_avg' => 91, 'rr' => 26.0, 'ss' => 2.0, 'ff_x' => 4, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'NW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-25', 'tn' => 24.6, 'tx' => 30.8, 'tavg' => 27.2, 'rh_avg' => 86, 'rr' => 3.2, 'ss' => 2.3, 'ff_x' => 2, 'ddd_x' => 260, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-26', 'tn' => 24.6, 'tx' => 31.8, 'tavg' => 27.8, 'rh_avg' => 84, 'rr' => 10.8, 'ss' => 1.3, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-27', 'tn' => 25.4, 'tx' => 31.0, 'tavg' => 27.9, 'rh_avg' => 85, 'rr' => 2.8, 'ss' => 6.2, 'ff_x' => 2, 'ddd_x' => 20, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-28', 'tn' => 25.3, 'tx' => 32.8, 'tavg' => 28.0, 'rh_avg' => 84, 'rr' => 0.0, 'ss' => 0.0, 'ff_x' => 4, 'ddd_x' => 320, 'ff_avg' => 2, 'ddd_car' => 'NW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-29', 'tn' => 25.2, 'tx' => 29.4, 'tavg' => 26.9, 'rh_avg' => 81, 'rr' => 11.5, 'ss' => 5.5, 'ff_x' => 7, 'ddd_x' => 225, 'ff_avg' => 4, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-30', 'tn' => 23.8, 'tx' => 30.1, 'tavg' => 27.0, 'rh_avg' => 78, 'rr' => 0.0, 'ss' => 0.0, 'ff_x' => 5, 'ddd_x' => 320, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-01-31', 'tn' => 25.0, 'tx' => 32.4, 'tavg' => 28.5, 'rh_avg' => 75, 'rr' => 0.6, 'ss' => 0.0, 'ff_x' => 6, 'ddd_x' => 310, 'ff_avg' => 1, 'ddd_car' => 'NW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Januari 2025 berhasil disimpan!');
    }
}
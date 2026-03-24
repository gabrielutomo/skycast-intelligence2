<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataSeptember2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-09-01', 'tn' => 24.3, 'tx' => 30.0, 'tavg' => 26.9, 'rh_avg' => 84, 'rr' => 37.4, 'ss' => 0.0, 'ff_x' => 4, 'ddd_x' => 70, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-02', 'tn' => 25.6, 'tx' => 32.4, 'tavg' => 28.3, 'rh_avg' => 86, 'rr' => 0.9, 'ss' => 2.8, 'ff_x' => 4, 'ddd_x' => 120, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-03', 'tn' => 25.4, 'tx' => 32.9, 'tavg' => 28.2, 'rh_avg' => 79, 'rr' => 0, 'ss' => 7.5, 'ff_x' => 3, 'ddd_x' => 90, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-04', 'tn' => 26.2, 'tx' => 34.0, 'tavg' => 29.4, 'rh_avg' => 73, 'rr' => 0, 'ss' => 3.0, 'ff_x' => 4, 'ddd_x' => 69, 'ff_avg' => 1, 'ddd_car' => 'E', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-05', 'tn' => 24.8, 'tx' => 33.1, 'tavg' => 28.1, 'rh_avg' => 84, 'rr' => 0.6, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 174, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-06', 'tn' => 25.0, 'tx' => 32.0, 'tavg' => 28.4, 'rh_avg' => 80, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-07', 'tn' => 26.6, 'tx' => 31.8, 'tavg' => 29.0, 'rh_avg' => 80, 'rr' => 0, 'ss' => 3.0, 'ff_x' => 2, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-08', 'tn' => 25.9, 'tx' => 33.3, 'tavg' => 28.7, 'rh_avg' => 84, 'rr' => 0, 'ss' => 3.0, 'ff_x' => 2, 'ddd_x' => 157, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-09', 'tn' => 26.4, 'tx' => 31.6, 'tavg' => 27.6, 'rh_avg' => 83, 'rr' => 0, 'ss' => 7.0, 'ff_x' => 2, 'ddd_x' => 87, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-10', 'tn' => 25.4, 'tx' => 30.9, 'tavg' => 26.4, 'rh_avg' => 92, 'rr' => 4.2, 'ss' => 0.5, 'ff_x' => 3, 'ddd_x' => 67, 'ff_avg' => 1, 'ddd_car' => 'NE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-11', 'tn' => 24.8, 'tx' => 29.0, 'tavg' => 26.4, 'rh_avg' => 91, 'rr' => 27.8, 'ss' => 5.0, 'ff_x' => 2, 'ddd_x' => 142, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-12', 'tn' => 24.8, 'tx' => 33.0, 'tavg' => 28.4, 'rh_avg' => 78, 'rr' => 0, 'ss' => 0.2, 'ff_x' => 3, 'ddd_x' => 175, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-13', 'tn' => 24.8, 'tx' => 33.6, 'tavg' => 29.1, 'rh_avg' => 78, 'rr' => null, 'ss' => 5.6, 'ff_x' => 4, 'ddd_x' => 210, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-14', 'tn' => 27.0, 'tx' => 33.6, 'tavg' => 29.7, 'rh_avg' => 77, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-15', 'tn' => 25.4, 'tx' => 32.8, 'tavg' => 28.8, 'rh_avg' => 83, 'rr' => 33.0, 'ss' => 4.2, 'ff_x' => 3, 'ddd_x' => 194, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-16', 'tn' => 26.1, 'tx' => 32.3, 'tavg' => 28.2, 'rh_avg' => 87, 'rr' => null, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-17', 'tn' => 26.4, 'tx' => 31.8, 'tavg' => 28.7, 'rh_avg' => 79, 'rr' => 0, 'ss' => 1.5, 'ff_x' => 2, 'ddd_x' => 130, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-18', 'tn' => 25.2, 'tx' => 29.4, 'tavg' => 27.2, 'rh_avg' => 88, 'rr' => 4.1, 'ss' => 0.6, 'ff_x' => 3, 'ddd_x' => 49, 'ff_avg' => 1, 'ddd_car' => 'E', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-19', 'tn' => 25.0, 'tx' => 30.0, 'tavg' => 26.9, 'rh_avg' => 88, 'rr' => 0.2, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 350, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-20', 'tn' => 25.0, 'tx' => 27.2, 'tavg' => 25.2, 'rh_avg' => 95, 'rr' => 10.9, 'ss' => 1.6, 'ff_x' => 3, 'ddd_x' => 52, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-21', 'tn' => 23.9, 'tx' => 30.2, 'tavg' => 26.5, 'rh_avg' => 91, 'rr' => 14.8, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 110, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-22', 'tn' => 24.4, 'tx' => 33.6, 'tavg' => 28.2, 'rh_avg' => 87, 'rr' => 2.5, 'ss' => 2.7, 'ff_x' => 2, 'ddd_x' => 190, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-23', 'tn' => 25.8, 'tx' => 33.5, 'tavg' => 29.0, 'rh_avg' => 86, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 190, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-24', 'tn' => 27.0, 'tx' => 33.7, 'tavg' => 29.7, 'rh_avg' => 79, 'rr' => 0, 'ss' => 5.0, 'ff_x' => 3, 'ddd_x' => 172, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-25', 'tn' => 26.8, 'tx' => 34.0, 'tavg' => 29.8, 'rh_avg' => 78, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 175, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-26', 'tn' => 27.2, 'tx' => 34.0, 'tavg' => 30.3, 'rh_avg' => 77, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 140, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-27', 'tn' => 26.0, 'tx' => 32.1, 'tavg' => 27.5, 'rh_avg' => 84, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 140, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-28', 'tn' => 25.8, 'tx' => 33.9, 'tavg' => 28.8, 'rh_avg' => 84, 'rr' => 6.6, 'ss' => 2.7, 'ff_x' => 3, 'ddd_x' => 111, 'ff_avg' => 1, 'ddd_car' => 'E', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-29', 'tn' => 26.0, 'tx' => 33.4, 'tavg' => 28.9, 'rh_avg' => 83, 'rr' => 1.0, 'ss' => 7.0, 'ff_x' => 5, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-09-30', 'tn' => 27.0, 'tx' => 30.7, 'tavg' => 26.9, 'rh_avg' => 90, 'rr' => 0, 'ss' => 4.5, 'ff_x' => 3, 'ddd_x' => 82, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim September 2025 berhasil disimpan!');
    }
}
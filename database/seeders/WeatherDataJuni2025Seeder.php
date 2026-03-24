<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataJuni2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-06-01', 'tn' => 27.0, 'tx' => 32.4, 'tavg' => 29.1, 'rh_avg' => 84, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 190, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-02', 'tn' => 27.4, 'tx' => 33.0, 'tavg' => 29.3, 'rh_avg' => 84, 'rr' => 0, 'ss' => 3.0, 'ff_x' => 3, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-03', 'tn' => 26.8, 'tx' => 33.6, 'tavg' => 29.6, 'rh_avg' => 78, 'rr' => 0, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-04', 'tn' => 26.4, 'tx' => 33.6, 'tavg' => 29.1, 'rh_avg' => 79, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 210, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-05', 'tn' => 27.0, 'tx' => 33.4, 'tavg' => 30.1, 'rh_avg' => 77, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 160, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-06', 'tn' => 27.4, 'tx' => 33.8, 'tavg' => 30.0, 'rh_avg' => 76, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-07', 'tn' => 27.5, 'tx' => 33.8, 'tavg' => 29.7, 'rh_avg' => 77, 'rr' => 0, 'ss' => 6.7, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-08', 'tn' => 27.8, 'tx' => 33.6, 'tavg' => 30.4, 'rh_avg' => 68, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 4, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-09', 'tn' => 27.8, 'tx' => 33.6, 'tavg' => 30.0, 'rh_avg' => 77, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-10', 'tn' => 27.4, 'tx' => 33.2, 'tavg' => 29.6, 'rh_avg' => 75, 'rr' => 0, 'ss' => 5.2, 'ff_x' => 4, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'SW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-11', 'tn' => 27.5, 'tx' => 33.2, 'tavg' => 30.0, 'rh_avg' => 73, 'rr' => 0, 'ss' => 4.1, 'ff_x' => 3, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-12', 'tn' => 26.7, 'tx' => 33.8, 'tavg' => 28.9, 'rh_avg' => 81, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 10, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-13', 'tn' => 25.8, 'tx' => 33.7, 'tavg' => 29.3, 'rh_avg' => 71, 'rr' => 2.6, 'ss' => 5.0, 'ff_x' => 3, 'ddd_x' => 71, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-14', 'tn' => 26.0, 'tx' => 33.0, 'tavg' => 28.2, 'rh_avg' => 82, 'rr' => 3.0, 'ss' => 4.7, 'ff_x' => 3, 'ddd_x' => 110, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-15', 'tn' => 25.8, 'tx' => 32.6, 'tavg' => 27.6, 'rh_avg' => 81, 'rr' => null, 'ss' => 7.2, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-16', 'tn' => 25.6, 'tx' => 30.8, 'tavg' => 26.6, 'rh_avg' => 89, 'rr' => 25.5, 'ss' => 2.5, 'ff_x' => 3, 'ddd_x' => 67, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-17', 'tn' => 26.2, 'tx' => 33.8, 'tavg' => 27.3, 'rh_avg' => 88, 'rr' => 7.7, 'ss' => 4.5, 'ff_x' => 3, 'ddd_x' => 360, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-18', 'tn' => 25.2, 'tx' => 30.6, 'tavg' => 26.7, 'rh_avg' => 87, 'rr' => 25.5, 'ss' => 3.0, 'ff_x' => 2, 'ddd_x' => 110, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-19', 'tn' => 24.8, 'tx' => 28.4, 'tavg' => 26.4, 'rh_avg' => 86, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-20', 'tn' => 25.0, 'tx' => 31.9, 'tavg' => 27.7, 'rh_avg' => 82, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 4, 'ddd_x' => 130, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-21', 'tn' => 25.8, 'tx' => 32.4, 'tavg' => 28.4, 'rh_avg' => 77, 'rr' => null, 'ss' => 4.6, 'ff_x' => 4, 'ddd_x' => 160, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-22', 'tn' => 25.8, 'tx' => 32.6, 'tavg' => 28.0, 'rh_avg' => 83, 'rr' => 3.5, 'ss' => 7.5, 'ff_x' => 4, 'ddd_x' => 40, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-23', 'tn' => 23.9, 'tx' => 29.6, 'tavg' => 26.0, 'rh_avg' => 91, 'rr' => 39.6, 'ss' => 3.0, 'ff_x' => 2, 'ddd_x' => 45, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-24', 'tn' => 24.1, 'tx' => 30.0, 'tavg' => 26.5, 'rh_avg' => 88, 'rr' => 16.2, 'ss' => 1.1, 'ff_x' => 4, 'ddd_x' => 30, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-25', 'tn' => 24.5, 'tx' => 32.8, 'tavg' => 28.0, 'rh_avg' => 86, 'rr' => null, 'ss' => 0.0, 'ff_x' => 4, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-26', 'tn' => 26.2, 'tx' => 33.6, 'tavg' => 29.3, 'rh_avg' => 80, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 183, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-27', 'tn' => 25.6, 'tx' => 31.2, 'tavg' => 28.3, 'rh_avg' => 80, 'rr' => 0, 'ss' => 7.0, 'ff_x' => 2, 'ddd_x' => 214, 'ff_avg' => 1, 'ddd_car' => 'SW', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-28', 'tn' => 27.0, 'tx' => 31.8, 'tavg' => 28.3, 'rh_avg' => 77, 'rr' => 0, 'ss' => 2.0, 'ff_x' => 6, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-29', 'tn' => 24.2, 'tx' => 29.2, 'tavg' => 27.0, 'rh_avg' => 84, 'rr' => 3.8, 'ss' => 3.2, 'ff_x' => 2, 'ddd_x' => 40, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-06-30', 'tn' => 25.2, 'tx' => 28.2, 'tavg' => 25.3, 'rh_avg' => 93, 'rr' => null, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 150, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Juni 2025 berhasil disimpan!');
    }
}
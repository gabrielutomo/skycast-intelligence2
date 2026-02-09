<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataJuli2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-07-01', 'tn' => 24.0, 'tx' => 31.2, 'tavg' => 27.1, 'rh_avg' => 89, 'rr' => 43.2, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 130, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-02', 'tn' => 24.6, 'tx' => 32.4, 'tavg' => 27.9, 'rh_avg' => 84, 'rr' => 4.2, 'ss' => 6.0, 'ff_x' => 2, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-03', 'tn' => 24.6, 'tx' => 31.3, 'tavg' => 27.2, 'rh_avg' => 86, 'rr' => 1.0, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 100, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-04', 'tn' => 25.4, 'tx' => 32.8, 'tavg' => 28.0, 'rh_avg' => 85, 'rr' => null, 'ss' => 2.7, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-05', 'tn' => 26.0, 'tx' => 31.4, 'tavg' => 28.2, 'rh_avg' => 83, 'rr' => 0, 'ss' => 6.2, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-06', 'tn' => 25.4, 'tx' => 32.6, 'tavg' => 28.5, 'rh_avg' => 82, 'rr' => 0, 'ss' => 2.3, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-07', 'tn' => 25.8, 'tx' => 32.8, 'tavg' => 28.4, 'rh_avg' => 80, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-08', 'tn' => 26.0, 'tx' => 33.6, 'tavg' => 29.0, 'rh_avg' => 72, 'rr' => 0, 'ss' => 5.0, 'ff_x' => 2, 'ddd_x' => 179, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-09', 'tn' => 25.4, 'tx' => 32.4, 'tavg' => 28.5, 'rh_avg' => 79, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-10', 'tn' => 25.5, 'tx' => 32.0, 'tavg' => 28.6, 'rh_avg' => 69, 'rr' => 3.6, 'ss' => 5.5, 'ff_x' => 3, 'ddd_x' => 186, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-11', 'tn' => 26.2, 'tx' => 32.9, 'tavg' => 29.2, 'rh_avg' => 75, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 220, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-12', 'tn' => 25.6, 'tx' => 33.0, 'tavg' => 28.6, 'rh_avg' => 76, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 49, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-13', 'tn' => 25.2, 'tx' => 30.4, 'tavg' => 27.6, 'rh_avg' => 81, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-14', 'tn' => 25.2, 'tx' => 31.4, 'tavg' => 28.7, 'rh_avg' => 80, 'rr' => 0, 'ss' => 2.2, 'ff_x' => 2, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-15', 'tn' => 25.8, 'tx' => 31.2, 'tavg' => 28.1, 'rh_avg' => 80, 'rr' => 2.4, 'ss' => 0.0, 'ff_x' => 4, 'ddd_x' => 166, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-16', 'tn' => 25.4, 'tx' => 32.6, 'tavg' => 28.5, 'rh_avg' => 78, 'rr' => 1.8, 'ss' => 3.5, 'ff_x' => 3, 'ddd_x' => 195, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-17', 'tn' => 27.0, 'tx' => 32.5, 'tavg' => 29.2, 'rh_avg' => 77, 'rr' => 0.4, 'ss' => 5.0, 'ff_x' => 3, 'ddd_x' => 167, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-18', 'tn' => 26.2, 'tx' => 32.6, 'tavg' => 29.5, 'rh_avg' => 73, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 140, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-19', 'tn' => 26.8, 'tx' => 33.2, 'tavg' => 29.7, 'rh_avg' => 74, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 190, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-20', 'tn' => 26.4, 'tx' => 33.2, 'tavg' => 29.4, 'rh_avg' => 70, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-21', 'tn' => 27.2, 'tx' => 32.4, 'tavg' => 29.3, 'rh_avg' => 78, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-22', 'tn' => 24.6, 'tx' => 30.6, 'tavg' => 26.9, 'rh_avg' => 83, 'rr' => 2.2, 'ss' => 7.7, 'ff_x' => 2, 'ddd_x' => 101, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-23', 'tn' => 24.2, 'tx' => 32.8, 'tavg' => 27.7, 'rh_avg' => 77, 'rr' => 0.2, 'ss' => 4.0, 'ff_x' => 2, 'ddd_x' => 188, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-24', 'tn' => 24.4, 'tx' => 33.4, 'tavg' => 29.0, 'rh_avg' => 77, 'rr' => 0, 'ss' => 6.2, 'ff_x' => 4, 'ddd_x' => 190, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-25', 'tn' => 25.9, 'tx' => 31.4, 'tavg' => 28.7, 'rh_avg' => 81, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 100, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-26', 'tn' => 26.0, 'tx' => 32.3, 'tavg' => 28.5, 'rh_avg' => 82, 'rr' => 0.3, 'ss' => 2.8, 'ff_x' => 2, 'ddd_x' => 220, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-27', 'tn' => 26.4, 'tx' => 33.8, 'tavg' => 29.2, 'rh_avg' => 81, 'rr' => 0, 'ss' => 3.0, 'ff_x' => 3, 'ddd_x' => 172, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-28', 'tn' => 25.1, 'tx' => 29.7, 'tavg' => 27.1, 'rh_avg' => 91, 'rr' => 12.0, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-29', 'tn' => 26.2, 'tx' => 31.8, 'tavg' => 28.5, 'rh_avg' => 85, 'rr' => 11.9, 'ss' => 1.5, 'ff_x' => 2, 'ddd_x' => 176, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-30', 'tn' => 26.2, 'tx' => 30.7, 'tavg' => 27.7, 'rh_avg' => 88, 'rr' => null, 'ss' => 3.8, 'ff_x' => 2, 'ddd_x' => 190, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-07-31', 'tn' => 25.6, 'tx' => 29.8, 'tavg' => 27.1, 'rh_avg' => 88, 'rr' => 18.2, 'ss' => 2.1, 'ff_x' => 2, 'ddd_x' => 91, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Juli 2025 berhasil disimpan!');
    }
}
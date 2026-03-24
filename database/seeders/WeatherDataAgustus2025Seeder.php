<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataAgustus2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-08-01', 'tn' => 26.0, 'tx' => 31.7, 'tavg' => 28.3, 'rh_avg' => 80, 'rr' => 0, 'ss' => 0.1, 'ff_x' => 2, 'ddd_x' => 81, 'ff_avg' => 1, 'ddd_car' => 'E', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-02', 'tn' => 25.0, 'tx' => 33.0, 'tavg' => 28.2, 'rh_avg' => 79, 'rr' => 0, 'ss' => 4.0, 'ff_x' => 5, 'ddd_x' => 70, 'ff_avg' => 1, 'ddd_car' => 'E', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-03', 'tn' => 25.8, 'tx' => 32.6, 'tavg' => 28.7, 'rh_avg' => 82, 'rr' => 0, 'ss' => 7.2, 'ff_x' => 3, 'ddd_x' => 40, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-04', 'tn' => 25.8, 'tx' => 32.5, 'tavg' => 28.5, 'rh_avg' => 78, 'rr' => 0, 'ss' => 4.5, 'ff_x' => 2, 'ddd_x' => 300, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-05', 'tn' => 25.6, 'tx' => 32.6, 'tavg' => 27.8, 'rh_avg' => 84, 'rr' => 0, 'ss' => 2.8, 'ff_x' => 2, 'ddd_x' => 237, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-06', 'tn' => 25.3, 'tx' => 34.2, 'tavg' => 28.5, 'rh_avg' => 84, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-07', 'tn' => 25.4, 'tx' => 34.3, 'tavg' => 28.8, 'rh_avg' => 79, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-08', 'tn' => 26.8, 'tx' => 33.8, 'tavg' => 30.0, 'rh_avg' => 75, 'rr' => 0.8, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 210, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-09', 'tn' => 26.0, 'tx' => 33.0, 'tavg' => 29.0, 'rh_avg' => 74, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 143, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-10', 'tn' => 27.2, 'tx' => 34.0, 'tavg' => 29.7, 'rh_avg' => 78, 'rr' => 0, 'ss' => 7.8, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-11', 'tn' => 25.4, 'tx' => 33.0, 'tavg' => 28.2, 'rh_avg' => 82, 'rr' => 1.0, 'ss' => 6.1, 'ff_x' => 3, 'ddd_x' => 182, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-12', 'tn' => 25.3, 'tx' => 32.4, 'tavg' => 28.0, 'rh_avg' => 77, 'rr' => 1.2, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 190, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-13', 'tn' => 25.0, 'tx' => 29.8, 'tavg' => 26.3, 'rh_avg' => 88, 'rr' => 0, 'ss' => 3.7, 'ff_x' => 6, 'ddd_x' => 40, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-14', 'tn' => 24.4, 'tx' => 27.0, 'tavg' => 25.2, 'rh_avg' => 90, 'rr' => 6.1, 'ss' => 0.9, 'ff_x' => 5, 'ddd_x' => 110, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-15', 'tn' => 24.2, 'tx' => 31.8, 'tavg' => 27.2, 'rh_avg' => 83, 'rr' => 40.0, 'ss' => 0.2, 'ff_x' => 2, 'ddd_x' => 100, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-16', 'tn' => 25.2, 'tx' => 29.5, 'tavg' => 25.9, 'rh_avg' => 88, 'rr' => 0, 'ss' => 5.8, 'ff_x' => 2, 'ddd_x' => 210, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-17', 'tn' => 24.3, 'tx' => 32.6, 'tavg' => 27.5, 'rh_avg' => 85, 'rr' => 36.4, 'ss' => 2.0, 'ff_x' => 4, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-18', 'tn' => 25.4, 'tx' => 29.8, 'tavg' => 25.9, 'rh_avg' => 92, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 40, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-19', 'tn' => 24.4, 'tx' => 27.8, 'tavg' => 25.3, 'rh_avg' => 94, 'rr' => null, 'ss' => 3.2, 'ff_x' => 4, 'ddd_x' => 70, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-20', 'tn' => 23.6, 'tx' => 30.0, 'tavg' => 27.8, 'rh_avg' => 86, 'rr' => 30.2, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-21', 'tn' => 24.6, 'tx' => 32.2, 'tavg' => 27.5, 'rh_avg' => 87, 'rr' => 0, 'ss' => 1.0, 'ff_x' => 3, 'ddd_x' => 147, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-22', 'tn' => 24.6, 'tx' => 32.4, 'tavg' => 28.2, 'rh_avg' => 79, 'rr' => 0.2, 'ss' => 0.0, 'ff_x' => 5, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-23', 'tn' => 25.6, 'tx' => 33.6, 'tavg' => 29.3, 'rh_avg' => 83, 'rr' => null, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-24', 'tn' => 25.4, 'tx' => 33.6, 'tavg' => 28.7, 'rh_avg' => 80, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 140, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-25', 'tn' => 25.4, 'tx' => 32.5, 'tavg' => 28.7, 'rh_avg' => 78, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 5, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-26', 'tn' => 26.3, 'tx' => 33.8, 'tavg' => 30.1, 'rh_avg' => 77, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 2, 'ddd_x' => 166, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-27', 'tn' => 25.1, 'tx' => 34.0, 'tavg' => 28.9, 'rh_avg' => 77, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-28', 'tn' => 26.4, 'tx' => 30.8, 'tavg' => 28.8, 'rh_avg' => 81, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 5, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-29', 'tn' => 25.3, 'tx' => 32.4, 'tavg' => 28.3, 'rh_avg' => 83, 'rr' => 23.8, 'ss' => 1.6, 'ff_x' => 8, 'ddd_x' => 4, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-30', 'tn' => 25.0, 'tx' => 30.4, 'tavg' => 27.2, 'rh_avg' => 89, 'rr' => 58.3, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-08-31', 'tn' => 25.3, 'tx' => 29.2, 'tavg' => 26.6, 'rh_avg' => 90, 'rr' => 0, 'ss' => 1.0, 'ff_x' => 2, 'ddd_x' => 130, 'ff_avg' => 0, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Agustus 2025 berhasil disimpan!');
    }
}
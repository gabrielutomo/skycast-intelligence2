<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataMaret2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-03-01', 'tn' => 24.6, 'tx' => 34.2, 'tavg' => 28.1, 'rh_avg' => 83, 'rr' => 57.2, 'ss' => 8.0, 'ff_x' => 5, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-02', 'tn' => 25.6, 'tx' => 30.6, 'tavg' => 27.5, 'rh_avg' => 88, 'rr' => 0.6, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 70, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-03', 'tn' => 25.8, 'tx' => 33.2, 'tavg' => 29.0, 'rh_avg' => 78, 'rr' => 1.5, 'ss' => 0.8, 'ff_x' => 3, 'ddd_x' => 120, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-04', 'tn' => 26.5, 'tx' => 30.0, 'tavg' => 28.1, 'rh_avg' => 80, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-05', 'tn' => 25.8, 'tx' => 30.2, 'tavg' => 27.7, 'rh_avg' => 83, 'rr' => 7.5, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-06', 'tn' => 24.7, 'tx' => 33.4, 'tavg' => 28.1, 'rh_avg' => 80, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 6, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-07', 'tn' => 26.2, 'tx' => 31.2, 'tavg' => 28.1, 'rh_avg' => 81, 'rr' => 0.6, 'ss' => 4.8, 'ff_x' => 6, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-08', 'tn' => 26.2, 'tx' => 33.4, 'tavg' => 29.0, 'rh_avg' => 75, 'rr' => 0.4, 'ss' => 0.8, 'ff_x' => 6, 'ddd_x' => 180, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-09', 'tn' => 25.2, 'tx' => 32.2, 'tavg' => 28.6, 'rh_avg' => 75, 'rr' => 2.5, 'ss' => 8.0, 'ff_x' => 4, 'ddd_x' => 73, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-10', 'tn' => 25.8, 'tx' => 34.0, 'tavg' => 28.6, 'rh_avg' => 80, 'rr' => 0, 'ss' => 5.0, 'ff_x' => 4, 'ddd_x' => 50, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-11', 'tn' => 26.0, 'tx' => 35.0, 'tavg' => 28.2, 'rh_avg' => 75, 'rr' => 0, 'ss' => 0.3, 'ff_x' => 4, 'ddd_x' => 230, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-12', 'tn' => 24.4, 'tx' => 33.2, 'tavg' => 28.3, 'rh_avg' => 85, 'rr' => 90.7, 'ss' => 7.1, 'ff_x' => 4, 'ddd_x' => 300, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-13', 'tn' => 24.4, 'tx' => 34.8, 'tavg' => 28.8, 'rh_avg' => 83, 'rr' => 0, 'ss' => 5.9, 'ff_x' => 3, 'ddd_x' => 150, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-14', 'tn' => 26.4, 'tx' => 33.1, 'tavg' => 29.1, 'rh_avg' => 74, 'rr' => 0, 'ss' => 5.0, 'ff_x' => 4, 'ddd_x' => 270, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-15', 'tn' => 25.2, 'tx' => 31.2, 'tavg' => 27.5, 'rh_avg' => 82, 'rr' => 0, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 190, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-16', 'tn' => 25.3, 'tx' => 32.6, 'tavg' => 28.8, 'rh_avg' => 73, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 5, 'ddd_x' => 50, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-17', 'tn' => 25.8, 'tx' => 32.8, 'tavg' => 27.8, 'rh_avg' => 86, 'rr' => 11.8, 'ss' => 0.6, 'ff_x' => 3, 'ddd_x' => 240, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-18', 'tn' => 24.5, 'tx' => 33.2, 'tavg' => 28.2, 'rh_avg' => 81, 'rr' => 35.8, 'ss' => 5.8, 'ff_x' => 3, 'ddd_x' => 310, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-19', 'tn' => 24.6, 'tx' => 33.4, 'tavg' => 27.9, 'rh_avg' => 78, 'rr' => 6.9, 'ss' => 4.0, 'ff_x' => 4, 'ddd_x' => 330, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-20', 'tn' => 24.2, 'tx' => 31.7, 'tavg' => 27.9, 'rh_avg' => 79, 'rr' => 27.8, 'ss' => 5.0, 'ff_x' => 7, 'ddd_x' => 225, 'ff_avg' => 3, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-21', 'tn' => 24.6, 'tx' => 34.8, 'tavg' => 29.0, 'rh_avg' => 68, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 7, 'ddd_x' => 300, 'ff_avg' => 2, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-22', 'tn' => 26.6, 'tx' => 31.7, 'tavg' => 27.6, 'rh_avg' => 85, 'rr' => 0, 'ss' => 8.0, 'ff_x' => 3, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-23', 'tn' => 26.2, 'tx' => 33.0, 'tavg' => 28.4, 'rh_avg' => 79, 'rr' => 9.6, 'ss' => 2.1, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-24', 'tn' => 26.0, 'tx' => 32.2, 'tavg' => 29.1, 'rh_avg' => 72, 'rr' => 23.2, 'ss' => 1.0, 'ff_x' => 3, 'ddd_x' => 288, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-25', 'tn' => 26.4, 'tx' => 33.2, 'tavg' => 29.3, 'rh_avg' => 74, 'rr' => 0.2, 'ss' => 4.0, 'ff_x' => 4, 'ddd_x' => 90, 'ff_avg' => 2, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-26', 'tn' => 26.6, 'tx' => 32.2, 'tavg' => 29.0, 'rh_avg' => 77, 'rr' => 0.2, 'ss' => 2.7, 'ff_x' => 5, 'ddd_x' => 260, 'ff_avg' => 2, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-27', 'tn' => 26.4, 'tx' => 33.4, 'tavg' => 28.6, 'rh_avg' => 85, 'rr' => 0.6, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 230, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-28', 'tn' => 26.8, 'tx' => 30.6, 'tavg' => 28.1, 'rh_avg' => 80, 'rr' => 1.6, 'ss' => 2.3, 'ff_x' => 2, 'ddd_x' => 270, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-29', 'tn' => 25.8, 'tx' => 34.5, 'tavg' => 29.2, 'rh_avg' => 76, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 150, 'ff_avg' => 2, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-30', 'tn' => 26.0, 'tx' => 33.7, 'tavg' => 29.8, 'rh_avg' => 73, 'rr' => 0, 'ss' => 4.9, 'ff_x' => 6, 'ddd_x' => 149, 'ff_avg' => 3, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-03-31', 'tn' => 27.2, 'tx' => 32.3, 'tavg' => 28.6, 'rh_avg' => 74, 'rr' => 0, 'ss' => 2.1, 'ff_x' => 2, 'ddd_x' => 240, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Maret 2025 berhasil disimpan!');
    }
}
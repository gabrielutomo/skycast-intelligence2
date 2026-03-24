<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeatherData;

class WeatherDataDesember2025Seeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2025-12-01', 'tn' => 27.2, 'tx' => 34.7, 'tavg' => 30.0, 'rh_avg' => 82, 'rr' => 0.5, 'ss' => 7.7, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-02', 'tn' => 27.6, 'tx' => 35.1, 'tavg' => 30.5, 'rh_avg' => 80, 'rr' => 0, 'ss' => 7.8, 'ff_x' => 2, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-03', 'tn' => 26.5, 'tx' => 34.0, 'tavg' => 28.5, 'rh_avg' => 86, 'rr' => 10.6, 'ss' => 6.0, 'ff_x' => 3, 'ddd_x' => 136, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-04', 'tn' => 25.9, 'tx' => 31.8, 'tavg' => 28.0, 'rh_avg' => 86, 'rr' => 52.9, 'ss' => 4.5, 'ff_x' => 2, 'ddd_x' => 190, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-05', 'tn' => 25.0, 'tx' => 31.6, 'tavg' => 28.0, 'rh_avg' => 84, 'rr' => 0, 'ss' => 3.0, 'ff_x' => 3, 'ddd_x' => 170, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-06', 'tn' => 26.2, 'tx' => 32.6, 'tavg' => 28.4, 'rh_avg' => 87, 'rr' => 1.6, 'ss' => 2.1, 'ff_x' => 2, 'ddd_x' => 310, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-07', 'tn' => 25.8, 'tx' => 31.2, 'tavg' => 27.5, 'rh_avg' => 82, 'rr' => 0, 'ss' => 1.8, 'ff_x' => 2, 'ddd_x' => 197, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-08', 'tn' => 25.5, 'tx' => 33.1, 'tavg' => 27.9, 'rh_avg' => 86, 'rr' => 1.4, 'ss' => 3.0, 'ff_x' => 2, 'ddd_x' => 144, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-09', 'tn' => 24.6, 'tx' => 31.0, 'tavg' => 27.4, 'rh_avg' => 88, 'rr' => 8.4, 'ss' => 6.8, 'ff_x' => 2, 'ddd_x' => 160, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-10', 'tn' => 24.5, 'tx' => 31.2, 'tavg' => 27.2, 'rh_avg' => 90, 'rr' => 5.2, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 180, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-11', 'tn' => 24.8, 'tx' => 33.1, 'tavg' => 28.2, 'rh_avg' => 83, 'rr' => 0.6, 'ss' => 2.0, 'ff_x' => 2, 'ddd_x' => 280, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-12', 'tn' => 26.0, 'tx' => 33.1, 'tavg' => 29.2, 'rh_avg' => 83, 'rr' => 12.4, 'ss' => 4.3, 'ff_x' => 3, 'ddd_x' => 144, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-13', 'tn' => 25.8, 'tx' => 33.0, 'tavg' => 28.7, 'rh_avg' => 77, 'rr' => 0, 'ss' => 4.5, 'ff_x' => 3, 'ddd_x' => 284, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-14', 'tn' => 25.3, 'tx' => 33.4, 'tavg' => 27.7, 'rh_avg' => 87, 'rr' => 0, 'ss' => 3.2, 'ff_x' => 4, 'ddd_x' => 289, 'ff_avg' => 2, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-15', 'tn' => 25.6, 'tx' => 33.2, 'tavg' => 29.1, 'rh_avg' => 73, 'rr' => 0, 'ss' => 1.0, 'ff_x' => 3, 'ddd_x' => 228, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-16', 'tn' => 26.8, 'tx' => 33.7, 'tavg' => 28.9, 'rh_avg' => 83, 'rr' => null, 'ss' => 1.8, 'ff_x' => 3, 'ddd_x' => 194, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-17', 'tn' => 24.8, 'tx' => 34.7, 'tavg' => 28.9, 'rh_avg' => 83, 'rr' => 4.0, 'ss' => 2.8, 'ff_x' => 2, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-18', 'tn' => 25.4, 'tx' => 31.3, 'tavg' => 28.3, 'rh_avg' => 74, 'rr' => 1.6, 'ss' => 2.5, 'ff_x' => 2, 'ddd_x' => 153, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-19', 'tn' => 25.9, 'tx' => 33.0, 'tavg' => 28.0, 'rh_avg' => 84, 'rr' => 0.2, 'ss' => 0.0, 'ff_x' => 2, 'ddd_x' => 220, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-20', 'tn' => 25.4, 'tx' => 32.8, 'tavg' => 27.8, 'rh_avg' => 81, 'rr' => 10.1, 'ss' => 4.0, 'ff_x' => 3, 'ddd_x' => 270, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-21', 'tn' => 25.6, 'tx' => 33.5, 'tavg' => 27.8, 'rh_avg' => 90, 'rr' => 20.4, 'ss' => 5.6, 'ff_x' => 3, 'ddd_x' => 240, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-22', 'tn' => 25.2, 'tx' => 34.0, 'tavg' => 28.9, 'rh_avg' => 80, 'rr' => 21.7, 'ss' => 4.1, 'ff_x' => 3, 'ddd_x' => 286, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-23', 'tn' => 25.0, 'tx' => 32.8, 'tavg' => 27.7, 'rh_avg' => 87, 'rr' => 35.3, 'ss' => 7.0, 'ff_x' => 3, 'ddd_x' => 260, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-24', 'tn' => 25.2, 'tx' => 31.0, 'tavg' => 27.8, 'rh_avg' => 86, 'rr' => 6.0, 'ss' => 4.2, 'ff_x' => 3, 'ddd_x' => 260, 'ff_avg' => 1, 'ddd_car' => 'W', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-25', 'tn' => 25.4, 'tx' => 33.2, 'tavg' => 28.5, 'rh_avg' => 88, 'rr' => 0, 'ss' => 0.0, 'ff_x' => 6, 'ddd_x' => 270, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-26', 'tn' => 25.2, 'tx' => 30.8, 'tavg' => 27.7, 'rh_avg' => 91, 'rr' => 27.4, 'ss' => 5.8, 'ff_x' => 2, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-27', 'tn' => 26.2, 'tx' => 33.7, 'tavg' => 29.0, 'rh_avg' => 85, 'rr' => 0, 'ss' => 0.5, 'ff_x' => 2, 'ddd_x' => 200, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-28', 'tn' => 26.4, 'tx' => 33.6, 'tavg' => 29.0, 'rh_avg' => 83, 'rr' => 0.8, 'ss' => 3.0, 'ff_x' => 2, 'ddd_x' => 164, 'ff_avg' => 1, 'ddd_car' => 'S', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-29', 'tn' => 26.3, 'tx' => 30.0, 'tavg' => 27.8, 'rh_avg' => 85, 'rr' => 8.5, 'ss' => 4.5, 'ff_x' => 3, 'ddd_x' => 140, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-30', 'tn' => 25.4, 'tx' => 33.1, 'tavg' => 28.0, 'rh_avg' => 82, 'rr' => 5.2, 'ss' => 0.0, 'ff_x' => 3, 'ddd_x' => 270, 'ff_avg' => 1, 'ddd_car' => 'C', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
            ['date' => '2025-12-31', 'tn' => 24.8, 'tx' => 30.7, 'tavg' => 27.3, 'rh_avg' => 87, 'rr' => 14.6, 'ss' => 5.8, 'ff_x' => 3, 'ddd_x' => 300, 'ff_avg' => 1, 'ddd_car' => 'SE', 'station_name' => 'Stasiun Meteorologi Maritim Panjang', 'station_wmo_id' => '96293'],
        ];

        foreach ($data as $record) {
            WeatherData::updateOrCreate(
                ['date' => $record['date']],
                $record
            );
        }

        $this->command->info('Data iklim Desember 2025 berhasil disimpan!');
    }
}
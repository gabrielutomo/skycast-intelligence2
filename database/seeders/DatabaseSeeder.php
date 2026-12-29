<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Checking database tables for seeding...');

        // 1. Kecamatan
        if (DB::table('kecamatans')->count() == 0 && $this->seederExists('KecamatanSeeder')) {
            $this->call(KecamatanSeeder::class);
        }

        // 2. Stasiun Cuaca
        if (DB::table('stations')->count() == 0 && $this->seederExists('StationSeeder')) {
            $this->call(StationSeeder::class);
        }

        // 3. Data Historis BMKG 2025 (weather_data - 365 hari)
        $monthlySeeders = [
            'WeatherDataJanuari2025Seeder', 'WeatherDataFebruari2025Seeder',
            'WeatherDataMaret2025Seeder', 'WeatherDataApril2025Seeder',
            'WeatherDataMei2025Seeder', 'WeatherDataJuni2025Seeder',
            'WeatherDataJuli2025Seeder', 'WeatherDataAgustus2025Seeder',
            'WeatherDataSeptember2025Seeder', 'WeatherDataOktober2025Seeder',
            'WeatherDataNovember2025Seeder', 'WeatherDataDesember2025Seeder',
        ];

        foreach ($monthlySeeders as $seeder) {
            if ($this->seederExists($seeder)) {
                $this->call("Database\\Seeders\\{$seeder}");
            }
        }

        // 4. Data Curah Hujan & Banjir per Kecamatan
        if (DB::table('rainfall_data')->count() == 0 && $this->seederExists('RainfallDataSeeder')) {
            $this->call(RainfallDataSeeder::class);
        }

        if (DB::table('flood_prediction_data')->count() == 0 && $this->seederExists('FloodPredictionDataSeeder')) {
            $this->call(FloodPredictionDataSeeder::class);
        }

        // 5. User Demo
        if (DB::table('users')->count() <= 1 && $this->seederExists('UserSeeder')) {
            $this->call(UserSeeder::class);
        }

        $this->command->info('🎉 Database seeding completed!');
    }

    private function seederExists(string $seederName): bool
    {
        return file_exists(database_path("seeders/{$seederName}.php"));
    }
}

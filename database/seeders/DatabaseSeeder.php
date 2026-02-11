<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Checking database tables for seeding...');
        
        // ========== 1. SEEDER KECAMATAN (UTAMA UNTUK LOKASI) ==========
        if (DB::table('kecamatans')->count() == 0 && $this->seederExists('KecamatanSeeder')) {
            $this->call(KecamatanSeeder::class);
            $this->command->info('✅ KecamatanSeeder seeded!');
        } else {
            $this->command->info('⏭️ Table kecamatans already has data.');
        }

        // ========== 2. SEEDER STASIUN CUACA ==========
        if (DB::table('stations')->count() == 0 && $this->seederExists('StationSeeder')) {
            $this->call(StationSeeder::class);
            $this->command->info('✅ StationSeeder seeded!');
        } else {
            $this->command->info('⏭️ Table stations already has data.');
        }

        // ========== 3. SEEDER CURAH HUJAN (DATA UTAMA) ==========
        if (DB::table('rainfall_data')->count() == 0) {
            if ($this->seederExists('RainfallDataSeeder')) {
                $this->call(RainfallDataSeeder::class);
                $this->command->info('✅ RainfallDataSeeder seeded!');
            }
            
            if ($this->seederExists('FloodPredictionDataSeeder')) {
                $this->call(FloodPredictionDataSeeder::class);
                $this->command->info('✅ FloodPredictionDataSeeder seeded!');
            }
        } else {
            $this->command->info('⏭️ Table rainfall_data already has data.');
        }
        
        // ========== 4. SEEDER BULANAN (OPSIONAL) ==========
        if (DB::table('rainfall_data')->count() < 100) {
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
                    $this->command->info("✅ {$seeder} seeded!");
                }
            }
        }
        
        // ========== 5. SEEDER USER ==========
        if (DB::table('users')->count() <= 1 && $this->seederExists('UserSeeder')) {
            $this->call(UserSeeder::class);
        }
        
        $this->command->info('🎉 Database check/seeding completed!');
    }
    
    private function seederExists($seederName)
    {
        $seederFile = database_path("seeders/{$seederName}.php");
        return file_exists($seederFile);
    }
}
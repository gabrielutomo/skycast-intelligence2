<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Skip seeding if data already exists (prevent duplicates on restart)
        if (DB::table('rainfall_data')->count() > 0) {
            $this->command->info('⏭️ Database already has data, skipping seeding.');
            return;
        }
        
        $this->command->info('🌱 Starting database seeding...');
        
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        
        // ========== SEEDER YANG UDAH PASTI ADA ==========
        if ($this->seederExists('RainfallDataSeeder')) {
            $this->call(RainfallDataSeeder::class);
            $this->command->info('✅ RainfallDataSeeder seeded!');
        }
        
        if ($this->seederExists('FloodPredictionDataSeeder')) {
            $this->call(FloodPredictionDataSeeder::class);
            $this->command->info('✅ FloodPredictionDataSeeder seeded!');
        }
        
        // ========== SEEDER BARU: KECAMATAN ==========
        if ($this->seederExists('KecamatanSeeder')) {
            $this->call(KecamatanSeeder::class);
            $this->command->info('✅ KecamatanSeeder seeded!');
        }
        
        // ========== SEEDER STASIUN CUACA ==========
        if ($this->seederExists('StationSeeder')) {
            $this->call(StationSeeder::class);
            $this->command->info('✅ StationSeeder seeded!');
        }
        
        // ========== SEEDER BULANAN (CEK SATU-SATU) ==========
        $monthlySeeders = [
            'WeatherDataJanuari2025Seeder',
            'WeatherDataFebruari2025Seeder', 
            'WeatherDataMaret2025Seeder',
            'WeatherDataApril2025Seeder',
            'WeatherDataMei2025Seeder',
            'WeatherDataJuni2025Seeder',
            'WeatherDataJuli2025Seeder',
            'WeatherDataAgustus2025Seeder',
            'WeatherDataSeptember2025Seeder',
            'WeatherDataOktober2025Seeder',
            'WeatherDataNovember2025Seeder',
            'WeatherDataDesember2025Seeder',
        ];
        
        foreach ($monthlySeeders as $seeder) {
            if ($this->seederExists($seeder)) {
                $this->call("Database\\Seeders\\{$seeder}");
                $this->command->info("✅ {$seeder} seeded!");
            }
        }
        
        // ========== SEEDER OPSIONAL ==========
        if ($this->seederExists('UserSeeder')) {
            $this->call(UserSeeder::class);
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        
        $this->command->info('🎉 Database seeding completed!');
    }
    
    private function seederExists($seederName)
    {
        $seederFile = database_path("seeders/{$seederName}.php");
        return file_exists($seederFile);
    }
}
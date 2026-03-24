<?php
// database/migrations/2026_02_04_103220_create_flood_prediction_data_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log; // Tambahkan ini

return new class extends Migration
{
    public function up(): void
    {
        // Cek dulu apakah tabel sudah ada
        if (Schema::hasTable('flood_prediction_data')) {
            Log::info('Table flood_prediction_data already exists, skipping...');
            return;
        }
        
        Schema::create('flood_prediction_data', function (Blueprint $table) {
            $table->id();
            $table->string('kecamatan');
            $table->string('kelurahan')->nullable();
            $table->decimal('longitude', 10, 6);
            $table->decimal('latitude', 10, 6);
            $table->decimal('rainfall_mm', 8, 2);
            $table->decimal('temperature_c', 5, 2);
            $table->decimal('humidity_percent', 5, 2);
            $table->decimal('wind_speed_kmh', 5, 2);
            $table->decimal('water_surface_elevation_m', 8, 2);
            $table->decimal('topography_slope_percent', 5, 2);
            $table->string('land_use_type');
            $table->decimal('flood_risk_percent', 5, 2);
            $table->date('date');
            $table->timestamps();
            
            // Index untuk query cepat
            $table->index(['kecamatan']);
            $table->index(['date']);
            $table->index(['kecamatan', 'date']);
        });
        
        // Log ke file log Laravel
        Log::info('Table flood_prediction_data created successfully');
        
        // Atau echo ke console (saat migrate:fresh)
        if (app()->runningInConsole()) {
            echo "✅ Table flood_prediction_data created successfully\n";
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('flood_prediction_data');
        
        // Log saat rollback
        Log::info('Table flood_prediction_data dropped');
        
        if (app()->runningInConsole()) {
            echo "🗑️  Table flood_prediction_data dropped\n";
        }
    }
};
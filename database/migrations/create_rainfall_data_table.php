<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rainfall_data', function (Blueprint $table) {
            $table->id();
            $table->decimal('longitude', 10, 6);
            $table->decimal('latitude', 10, 6);
            $table->string('location_name');
            $table->string('subdistrict');
            $table->decimal('rainfall_mm', 8, 2);
            $table->decimal('temperature_c', 5, 2);
            $table->decimal('humidity_percent', 5, 2);
            $table->decimal('wind_speed_kmh', 5, 2);
            $table->decimal('water_elevation_m', 8, 2);
            $table->decimal('topography_slope_percent', 5, 2);
            $table->string('land_use_type');
            $table->decimal('flood_risk_percent', 5, 2);
            $table->year('year');
            $table->string('month');
            $table->date('record_date');
            $table->timestamps();
            
            $table->index(['longitude', 'latitude']);
            $table->index('location_name');
            $table->index('year');
            $table->index('month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rainfall_data');
    }
};
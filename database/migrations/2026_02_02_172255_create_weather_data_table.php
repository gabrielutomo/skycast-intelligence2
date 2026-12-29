<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Tambahkan ini

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('station_id')->nullable();
            $table->string('station_name')->nullable();
            $table->string('station_wmo_id')->nullable();
            $table->date('date');
            
            // Kolom Suhu & Kelembapan
            $table->decimal('tn', 5, 2)->nullable(); 
            $table->decimal('tx', 5, 2)->nullable(); 
            $table->decimal('tavg', 5, 2)->nullable(); 
            $table->integer('rh_avg')->nullable(); 
            
            // Kolom Curah Hujan & Angin
            $table->decimal('rr', 8, 2)->nullable(); 
            $table->decimal('ss', 6, 2)->nullable(); 
            $table->integer('ff_x')->nullable(); 
            $table->integer('ddd_x')->nullable(); 
            $table->decimal('ff_avg', 5, 2)->nullable(); 
            $table->string('ddd_car', 10)->nullable(); 
            
            // Kolom Cadangan
            $table->decimal('temperature', 5, 2)->nullable();
            $table->integer('humidity')->nullable();
            $table->decimal('precipitation', 8, 2)->nullable();
            
            $table->timestamps();

            $table->index('date');
            $table->index('station_id');
            // Supaya tidak duplikat
            $table->unique(['station_id', 'date']);
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        }
        Schema::dropIfExists('weather_data');
        if (DB::getDriverName() === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        }
    }
};
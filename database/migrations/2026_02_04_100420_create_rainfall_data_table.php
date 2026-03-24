<?php
// database/migrations/2026_02_04_100420_create_rainfall_data_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rainfall_data', function (Blueprint $table) {
            $table->id();
            $table->string('kecamatan');
            $table->string('kelurahan')->nullable();
            $table->decimal('longitude', 10, 6)->nullable();  // Koordinat
            $table->decimal('latitude', 10, 6)->nullable();   // Koordinat
            $table->date('tanggal');
            $table->decimal('curah_hujan', 8, 2);            // dalam mm
            $table->decimal('suhu', 5, 2);                   // °C
            $table->decimal('kelembaban', 5, 2);             // %
            $table->decimal('kecepatan_angin', 5, 2);        // km/jam
            $table->decimal('elevasi', 8, 2)->nullable();    // meter
            $table->decimal('kemiringan', 5, 2)->nullable(); // %
            $table->string('jenis_lahan')->nullable();       // Urban, Pertanian, Hutan
            $table->timestamps();

            // Index untuk query cepat
            $table->index(['kecamatan']);
            $table->index(['tanggal']);
            $table->index(['kecamatan', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rainfall_data');
    }
};
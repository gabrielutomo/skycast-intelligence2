<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_wilayah')->unique(); // 18.71.01, 18.71.02, dll
            $table->string('name');
            $table->string('name_en')->nullable(); // English name
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('area_km2', 10, 2); // Luas wilayah dalam km2
            $table->integer('pop_2010')->nullable();
            $table->integer('pop_2020')->nullable();
            $table->integer('pop_2023')->nullable();
            $table->string('admin_centre'); // Pusat administrasi
            $table->integer('kelurahan_count'); // Jumlah kelurahan
            $table->string('postal_codes'); // Kode pos
            $table->string('type')->default('kecamatan'); // urban/rural/coastal
            $table->decimal('avg_rainfall', 8, 2)->nullable(); // Rata-rata curah hujan
            $table->decimal('avg_flood_risk', 5, 2)->nullable(); // Risiko banjir rata-rata
            $table->text('description')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kecamatans');
    }
};
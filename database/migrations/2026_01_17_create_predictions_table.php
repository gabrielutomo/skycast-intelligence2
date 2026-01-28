<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek dulu apakah tabel sudah ada
        if (!Schema::hasTable('predictions')) {
            Schema::create('predictions', function (Blueprint $table) {
                $table->id();
                $table->string('location_name');
                $table->date('prediction_date');
                $table->decimal('predicted_rainfall_mm', 8, 2)->default(0);
                $table->decimal('predicted_flood_risk', 5, 2)->default(0);
                $table->string('weather_condition')->default('Cerah');
                $table->decimal('confidence_score', 5, 2)->default(0);
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->timestamps();
                
                $table->index(['location_name', 'prediction_date']);
            });
            
            echo "Table 'predictions' created successfully.\n";
        } else {
            echo "Table 'predictions' already exists. Skipping...\n";
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
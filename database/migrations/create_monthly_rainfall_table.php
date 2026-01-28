<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_rainfall', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->string('month');
            $table->decimal('rainfall_mm', 8, 2);
            $table->decimal('average_temperature', 5, 2);
            $table->decimal('average_humidity', 5, 2);
            $table->integer('rainy_days');
            $table->string('season');
            $table->timestamps();
            
            $table->unique(['year', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_rainfall');
    }
};
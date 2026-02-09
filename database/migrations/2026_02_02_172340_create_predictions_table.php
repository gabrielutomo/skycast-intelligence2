<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->date('prediction_date');
            $table->decimal('predicted_rainfall', 8, 2);
            $table->decimal('confidence_level', 5, 2)->nullable();
            $table->text('algorithm_used')->nullable();
            $table->json('input_parameters')->nullable();
            $table->timestamps();
            
            $table->index('prediction_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
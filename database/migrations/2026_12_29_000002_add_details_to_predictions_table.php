<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            if (!Schema::hasColumn('predictions', 'user_id')) {
                $table->foreignId('user_id')->nullable()->index();
            }
            if (!Schema::hasColumn('predictions', 'kecamatan')) {
                $table->string('kecamatan')->nullable()->index();
            }
            if (!Schema::hasColumn('predictions', 'actual_rainfall')) {
                $table->decimal('actual_rainfall', 8, 2)->nullable();
            }
            if (!Schema::hasColumn('predictions', 'predicted_temperature')) {
                $table->decimal('predicted_temperature', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('predictions', 'predicted_humidity')) {
                $table->decimal('predicted_humidity', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('predictions', 'predicted_wind_speed')) {
                $table->decimal('predicted_wind_speed', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('predictions', 'predicted_wind_direction')) {
                $table->string('predicted_wind_direction', 10)->nullable();
            }
            if (!Schema::hasColumn('predictions', 'flood_risk_level')) {
                $table->decimal('flood_risk_level', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('predictions', 'weather_condition')) {
                $table->string('weather_condition', 50)->nullable();
            }
            if (!Schema::hasColumn('predictions', 'additional_data')) {
                $table->json('additional_data')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            $columns = [
                'user_id',
                'kecamatan',
                'actual_rainfall',
                'predicted_temperature',
                'predicted_humidity',
                'predicted_wind_speed',
                'predicted_wind_direction',
                'flood_risk_level',
                'weather_condition',
                'additional_data',
            ];
            $existing = array_filter($columns, fn ($col) => Schema::hasColumn('predictions', $col));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};

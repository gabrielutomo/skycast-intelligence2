<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weather_data', function (Blueprint $table) {
            // Menambahkan kolom yang diminta Seeder tapi belum ada di tabel
            if (!Schema::hasColumn('weather_data', 'tn')) {
                $table->decimal('tn', 5, 2)->nullable()->after('date');
            }
            if (!Schema::hasColumn('weather_data', 'tx')) {
                $table->decimal('tx', 5, 2)->nullable()->after('tn');
            }
            if (!Schema::hasColumn('weather_data', 'tavg')) {
                $table->decimal('tavg', 5, 2)->nullable()->after('tx');
            }
            if (!Schema::hasColumn('weather_data', 'ddd_car')) {
                $table->string('ddd_car', 10)->nullable();
            }
            // Tambahkan kolom lain jika Seeder masih komplain error
        });
    }

    public function down(): void
    {
        Schema::table('weather_data', function (Blueprint $table) {
            $table->dropColumn(['tn', 'tx', 'tavg', 'ddd_car']);
        });
    }
};
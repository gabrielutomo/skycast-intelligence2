<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PredictionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $predictions = [
            [
                'user_id' => 1,
                'location_name' => 'Rajabasa (Kel. Nyunyai)',
                'prediction_date' => Carbon::now()->addDays(1),
                'predicted_rainfall_mm' => 140,
                'predicted_flood_risk' => 80,
                'weather_condition' => 'Hujan Lebat',
                'confidence_score' => 85.5,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => 1,
                'location_name' => 'Teluk Betung Selatan',
                'prediction_date' => Carbon::now()->addDays(2),
                'predicted_rainfall_mm' => 150,
                'predicted_flood_risk' => 85,
                'weather_condition' => 'Hujan Lebat',
                'confidence_score' => 82.3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => 1,
                'location_name' => 'Kedamaian',
                'prediction_date' => Carbon::now()->addDays(3),
                'predicted_rainfall_mm' => 120,
                'predicted_flood_risk' => 70,
                'weather_condition' => 'Hujan Sedang',
                'confidence_score' => 78.9,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ];

        DB::table('predictions')->insert($predictions);
    }
}
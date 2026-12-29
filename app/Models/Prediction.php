<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kecamatan',
        'prediction_date',
        'predicted_rainfall',
        'actual_rainfall',
        'confidence_level',
        'algorithm_used',
        'predicted_temperature',
        'predicted_humidity',
        'predicted_wind_speed',
        'predicted_wind_direction',
        'flood_risk_level',
        'weather_condition',
        'input_parameters',
        'additional_data',
    ];

    protected $casts = [
        'prediction_date' => 'date',
        'predicted_rainfall' => 'float',
        'actual_rainfall' => 'float',
        'confidence_level' => 'float',
        'predicted_temperature' => 'float',
        'predicted_humidity' => 'float',
        'predicted_wind_speed' => 'float',
        'flood_risk_level' => 'float',
        'input_parameters' => 'array',
        'additional_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'location_name',
        'prediction_date',
        'predicted_rainfall_mm',
        'predicted_flood_risk',
        'weather_condition',
        'confidence_score'
    ];

    protected $casts = [
        'prediction_date' => 'date',
        'predicted_rainfall_mm' => 'decimal:2',
        'predicted_flood_risk' => 'decimal:2',
        'confidence_score' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
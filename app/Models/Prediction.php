<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'prediction_date',
        'predicted_rainfall',
        'confidence_level',
        'algorithm_used',
        'input_parameters'
    ];

    protected $casts = [
        'prediction_date' => 'date',
        'predicted_rainfall' => 'float',
        'confidence_level' => 'float',
        'input_parameters' => 'array'
    ];
}
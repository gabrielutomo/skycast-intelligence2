<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherData extends Model
{
    use HasFactory;

    protected $table = 'weather_data';

    protected $fillable = [
        'station_id',
        'date',
        'temperature',
        'humidity',
        'wind_speed',
        'wind_direction',
        'precipitation',
        'pressure',
        'visibility',
        'cloud_cover',
        'tag',
        'rh_avg',
        'rr',
        'ss',
        'ff_x',
        'ddd_x',
        'ff_avg',
    ];

    protected $casts = [
        'date' => 'date',
        'temperature' => 'float',
        'humidity' => 'integer',
        'wind_speed' => 'float',
        'precipitation' => 'float',
        'pressure' => 'float',
        'visibility' => 'float',
        'cloud_cover' => 'integer',
        'tag' => 'float',
        'rh_avg' => 'integer',
        'rr' => 'float',
        'ss' => 'float',
        'ff_x' => 'integer',
        'ddd_x' => 'integer',
        'ff_avg' => 'float',
    ];

    // COMMENT DULU relationship-nya
    // public function station()
    // {
    //     return $this->belongsTo(Station::class);
    // }

    // public function predictions()
    // {
    //     return $this->belongsToMany(Prediction::class, 'prediction_weather_data');
    // }

    // Scope untuk query yang sering digunakan
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('date', '>=', now()->subDays($days));
    }

    public function scopeByStation($query, $stationId)
    {
        return $query->where('station_id', $stationId);
    }
}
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
        'station_name',
        'station_wmo_id',
        'date',
        'tn',
        'tx',
        'tavg',
        'rh_avg',
        'rr',
        'ss',
        'ff_x',
        'ddd_x',
        'ff_avg',
        'ddd_car',
        'temperature',
        'humidity',
        'precipitation',
    ];

    protected $casts = [
        'date' => 'date',
        'tn' => 'float',
        'tx' => 'float',
        'tavg' => 'float',
        'rh_avg' => 'integer',
        'rr' => 'float',
        'ss' => 'float',
        'ff_x' => 'integer',
        'ddd_x' => 'integer',
        'ff_avg' => 'float',
        'temperature' => 'float',
        'humidity' => 'integer',
        'precipitation' => 'float',
    ];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('date', '>=', now()->subDays($days));
    }

    public function scopeByStation($query, $stationId)
    {
        return $query->where('station_id', $stationId);
    }
}

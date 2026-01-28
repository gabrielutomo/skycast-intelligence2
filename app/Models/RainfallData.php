<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RainfallData extends Model
{
    use HasFactory;

    protected $table = 'rainfall_data';
    
    protected $fillable = [
        'longitude',
        'latitude',
        'location_name',
        'subdistrict',
        'rainfall_mm',
        'temperature_c',
        'humidity_percent',
        'wind_speed_kmh',
        'water_elevation_m',
        'topography_slope_percent',
        'land_use_type',
        'flood_risk_percent',
        'year',
        'month',
        'record_date'
    ];

    protected $casts = [
        'record_date' => 'date',
        'rainfall_mm' => 'decimal:2',
        'temperature_c' => 'decimal:2',
        'humidity_percent' => 'decimal:2',
        'wind_speed_kmh' => 'decimal:2',
        'water_elevation_m' => 'decimal:2',
        'topography_slope_percent' => 'decimal:2',
        'flood_risk_percent' => 'decimal:2'
    ];

    public function scopeForLocation($query, $locationName)
    {
        return $query->where('location_name', $locationName);
    }

    public function scopeForYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeForMonth($query, $month)
    {
        return $query->where('month', $month);
    }

    public function getRiskLevelAttribute()
    {
        $risk = $this->flood_risk_percent;
        
        if ($risk >= 80) return 'Tinggi';
        if ($risk >= 60) return 'Sedang';
        return 'Rendah';
    }
}
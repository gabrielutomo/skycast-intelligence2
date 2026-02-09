<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'latitude',
        'longitude',
        'location',
        'elevation',
        'description'
    ];

    public function weatherData()
    {
        return $this->hasMany(WeatherData::class);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function getCurrentWeather()
    {
        return response()->json([
            'temperature' => 28,
            'humidity' => 82,
            'description' => 'Berawan',
            'wind_speed' => 12,
            'city' => 'Bandar Lampung'
        ]);
    }
}
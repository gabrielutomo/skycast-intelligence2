<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WeatherApiController;
use App\Http\Controllers\Api\PredictionApiController;
use App\Http\Controllers\Api\DataApiController;
use App\Http\Controllers\Api\MapApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API Routes (tanpa authentication)
Route::prefix('v1')->group(function () {
    // Weather API
    Route::get('/weather/current', [WeatherApiController::class, 'current']);
    Route::get('/weather/forecast', [WeatherApiController::class, 'forecast']);
    Route::get('/weather/historical', [WeatherApiController::class, 'historical']);
    
    // Location API
    Route::get('/locations', [MapApiController::class, 'locations']);
    Route::get('/locations/{id}', [MapApiController::class, 'locationDetail']);
    Route::get('/kecamatan', [MapApiController::class, 'kecamatan']);
    
    // Data API
    Route::get('/rainfall-data', [DataApiController::class, 'rainfallData']);
    Route::get('/flood-risk-data', [DataApiController::class, 'floodRiskData']);
    Route::get('/monthly-stats/{year}', [DataApiController::class, 'monthlyStats']);
});

// Protected API Routes (dengan authentication)
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Prediction API
    Route::post('/predict', [PredictionApiController::class, 'predict']);
    Route::get('/predictions', [PredictionApiController::class, 'index']);
    Route::get('/predictions/{id}', [PredictionApiController::class, 'show']);
    Route::delete('/predictions/{id}', [PredictionApiController::class, 'destroy']);
    
    // User-specific data
    Route::get('/user/predictions', [PredictionApiController::class, 'userPredictions']);
    Route::get('/user/history', [DataApiController::class, 'userHistory']);
    
    // Data upload/import
    Route::post('/data/upload', [DataApiController::class, 'upload']);
    Route::post('/data/import', [DataApiController::class, 'import']);
    
    // Export API
    Route::post('/export/prediction', [PredictionApiController::class, 'exportPrediction']);
    Route::post('/export/report', [DataApiController::class, 'exportReport']);
});

// API Documentation
Route::get('/api-docs', function () {
    return view('api.documentation');
});
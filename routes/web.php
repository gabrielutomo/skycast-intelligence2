<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\DataImportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\HistoricalDataController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke login page
Route::get('/', function () {
    return redirect()->route('login');
});

// --- EMERGENCY MIGRATION ROUTE ---
Route::get('/migrate-now', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return "<h1>Migration Success!</h1><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre>";
    } catch (\Exception $e) {
        return "<h1>Migration Failed</h1><pre>" . $e->getMessage() . "</pre>";
    }
});
// --- EMERGENCY SEED USER ROUTE ---
Route::get('/seed-user', function() {
    try {
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'admin@skycast.com'],
            [
                'name' => 'Admin SkyCast',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        return "<h1>✅ User Created!</h1><pre>Email: admin@skycast.com\nPassword: password123</pre><p><a href='/login'>Go to Login</a></p>";
    } catch (\Exception $e) {
        return "<h1>❌ Failed</h1><pre>" . $e->getMessage() . "</pre>";
    }
});
// --- EMERGENCY SEED DATA ROUTE ---
Route::get('/seed-data', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
        return "<h1>✅ Database Seeded!</h1><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre><p><a href='/dashboard'>Go to Dashboard</a></p>";
    } catch (\Exception $e) {
        return "<h1>❌ Seeding Failed</h1><pre>" . $e->getMessage() . "</pre>";
    }
});
// --- EMERGENCY DIAGNOSTIC ROUTE ---
Route::get('/check-db', function() {
    return [
        'users' => \App\Models\User::count(),
        'rainfall_data' => \App\Models\RainfallData::count(),
        'kecamatans' => \App\Models\Kecamatan::count(),
        'stations' => \App\Models\Station::count(),
    ];
});
// ---------------------------------

// Authentication Routes
Route::group(['namespace' => 'App\Http\Controllers\Auth'], function () {
    // Login Routes
    Route::get('login', 'LoginController@showLoginForm')->name('login');
    Route::post('login', 'LoginController@login');
    
    // Logout Route
    Route::post('logout', 'LoginController@logout')->name('logout');
    
    // Registration Routes
    Route::get('register', 'RegisterController@showRegistrationForm')->name('register');
    Route::post('register', 'RegisterController@register');
    
    // Password Reset Routes
    Route::get('password/reset', 'ForgotPasswordController@showLinkRequestForm')->name('password.request');
    Route::post('password/email', 'ForgotPasswordController@sendResetLinkEmail')->name('password.email');
    Route::get('password/reset/{token}', 'ResetPasswordController@showResetForm')->name('password.reset');
    Route::post('password/reset', 'ResetPasswordController@reset')->name('password.update');
});

// Public routes (tanpa authentication)
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/features', function () {
    return view('pages.features');
})->name('features');

Route::get('/api/documentation', function () {
    return view('pages.api-docs');
})->name('api.docs');

// Protected Routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard Route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Home Route (alias untuk dashboard)
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // ==================== DASHBOARD AJAX ROUTES ====================
    Route::post('/dashboard/update-location', [DashboardController::class, 'updateLocation'])->name('dashboard.updateLocation');
    Route::post('/dashboard/refresh-data', [DashboardController::class, 'refreshData'])->name('dashboard.refreshData');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chartData');
    Route::post('/api/location-weather', [DashboardController::class, 'getUserLocationWeather'])->name('api.location.weather');
    
    // ==================== PREDICTION ROUTES ====================
    Route::prefix('predictions')->group(function () {
        // Route untuk halaman utama prediksi
        Route::get('/', [PredictionController::class, 'index'])->name('predictions.index');
        
        // Route untuk prediksi KNN
        Route::get('/knn', [PredictionController::class, 'showKnnPage'])->name('predictions.knn.index');
        Route::post('/knn/process', [PredictionController::class, 'processKnn'])->name('predictions.knn.process');
        
        // Route untuk prediksi tradisional
        Route::post('/calculate', [PredictionController::class, 'calculate'])->name('predictions.calculate');
        Route::get('/result/{id}', [PredictionController::class, 'result'])->name('predictions.result');
        
        // Route untuk export prediksi
        Route::get('/export/{id}', [PredictionController::class, 'export'])->name('predictions.export');
    });
    
    // ==================== WEATHER DATA ROUTES ====================
    Route::prefix('weather')->group(function () {
        Route::get('/current', [WeatherController::class, 'getCurrent'])->name('weather.current');
        Route::get('/forecast', [WeatherController::class, 'getForecast'])->name('weather.forecast');
        Route::get('/historical', [WeatherController::class, 'getHistorical'])->name('weather.historical');
        
        // Realtime updates
        Route::get('/update', [WeatherController::class, 'updateWeather'])->name('weather.update');
    });
    
    // ==================== MAP & LOCATION ROUTES ====================
    Route::prefix('map')->group(function () {
        Route::get('/', [MapController::class, 'index'])->name('map.index');
        Route::get('/street-view', [MapController::class, 'streetView'])->name('map.street-view');
        
        // Route alternatif untuk kompatibilitas
        Route::get('/maps', [MapController::class, 'index'])->name('maps');
        
        // Street view & coordinates
        Route::post('/coordinates', [MapController::class, 'getCoordinates'])->name('map.coordinates');
        Route::get('/street-view/{lat}/{lng}', [MapController::class, 'streetView'])->name('map.street.view');
        
        // Live map routes
        Route::get('/live', [MapController::class, 'live'])->name('map.live');
        Route::get('/live/data', [MapController::class, 'getLiveData'])->name('map.live.data');
        Route::get('/live/rainfall/{kecamatanId}', [MapController::class, 'getRainfallData'])->name('map.live.rainfall');
        Route::get('/live/update', [MapController::class, 'updateLiveMap'])->name('map.live.update');
        
        // Kecamatan specific routes
        Route::get('/kecamatan/{id}/details', [MapController::class, 'getKecamatanDetails'])->name('map.kecamatan.details');
        Route::get('/kecamatan/{id}/history', [MapController::class, 'getKecamatanHistory'])->name('map.kecamatan.history');
        Route::get('/kecamatan/{id}/forecast', [MapController::class, 'getKecamatanForecast'])->name('map.kecamatan.forecast');
        
        // Weather station routes
        Route::get('/stations', [MapController::class, 'getWeatherStations'])->name('map.stations');
        Route::get('/station/{id}/data', [MapController::class, 'getStationData'])->name('map.station.data');
        
        // Flood alert routes
        Route::get('/alerts', [MapController::class, 'getFloodAlerts'])->name('map.alerts');
        Route::get('/alerts/{id}', [MapController::class, 'getAlertDetail'])->name('map.alert.detail');
        
        // Map layers control
        Route::post('/layer/toggle', [MapController::class, 'toggleLayer'])->name('map.layer.toggle');
        Route::get('/layers', [MapController::class, 'getMapLayers'])->name('map.layers');
        
        // Search and geocoding
        Route::get('/search/{query}', [MapController::class, 'searchLocation'])->name('map.search');
        Route::get('/geocode/{lat}/{lng}', [MapController::class, 'reverseGeocode'])->name('map.geocode');
        
        // Export map data
        Route::get('/export/kecamatan-data', [MapController::class, 'exportKecamatanData'])->name('map.export.kecamatan');
        Route::get('/export/rainfall-data', [MapController::class, 'exportRainfallData'])->name('map.export.rainfall');
    });
    
    // ==================== DATA MANAGEMENT ROUTES ====================
    Route::prefix('data')->group(function () {
        // Import Routes
        Route::get('/import', [DataImportController::class, 'index'])->name('data.import');
        Route::post('/import/flood-dataset', [DataImportController::class, 'importFloodDataset'])->name('data.import.flood');
        Route::post('/import/monthly-rainfall', [DataImportController::class, 'importMonthlyRainfall'])->name('data.import.monthly');
        Route::post('/import/bmkg-data', [DataImportController::class, 'importBmkgData'])->name('data.import.bmkg');
        
        // Historical Data Routes
        Route::get('/historical', [HistoricalDataController::class, 'index'])->name('data.historical.index');
        Route::get('/historical/{id}', [HistoricalDataController::class, 'show'])->name('data.historical.show');
        Route::get('/historical/location/{location}', [HistoricalDataController::class, 'byLocation'])->name('data.historical.location');
    });
    
    // ==================== LOCATIONS MANAGEMENT ROUTES ====================
    Route::prefix('locations')->group(function () {
        Route::get('/', [LocationController::class, 'index'])->name('locations.index');
        Route::get('/create', [LocationController::class, 'create'])->name('locations.create');
        Route::post('/', [LocationController::class, 'store'])->name('locations.store');
        Route::get('/{location}/edit', [LocationController::class, 'edit'])->name('locations.edit');
        Route::put('/{location}', [LocationController::class, 'update'])->name('locations.update');
        Route::delete('/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');
        Route::get('/search', [LocationController::class, 'search'])->name('locations.search');
    });
    
    // ==================== EXPORT ROUTES (DIPERBAIKI) ====================
    Route::prefix('export')->group(function () {
        // Export dari DashboardController
        Route::get('/dashboard/pdf', [DashboardController::class, 'downloadPDF'])->name('export.dashboard.pdf');
        Route::get('/dashboard/download-pdf', [DashboardController::class, 'downloadPDF'])->name('dashboard.downloadPDF');
        
        // Export dari ExportController
        Route::get('/rainfall/pdf', [ExportController::class, 'exportRainfallPDF'])->name('export.rainfall.pdf');
        Route::get('/rainfall/excel', [ExportController::class, 'exportRainfallExcel'])->name('export.rainfall.excel');
        Route::get('/stations/pdf', [ExportController::class, 'exportStationDataPDF'])->name('export.stations.pdf');
        
        // Existing export routes
        Route::get('/prediction/{id}', [ExportController::class, 'prediction'])->name('export.prediction');
        Route::get('/predictions/batch', [ExportController::class, 'batchPredictions'])->name('export.predictions.batch');
        Route::get('/historical-data', [ExportController::class, 'historicalData'])->name('export.historical.data');
        Route::get('/report/{type}', [ExportController::class, 'report'])->name('export.report');
        
        // Excel Exports
        Route::get('/excel/prediction/{id}', [ExportController::class, 'excelPrediction'])->name('export.excel.prediction');
        Route::get('/excel/historical', [ExportController::class, 'excelHistorical'])->name('export.excel.historical');
        Route::get('/excel/flood-risk', [ExportController::class, 'excelFloodRisk'])->name('export.excel.flood.risk');
    });
    
    // ==================== API ROUTES ====================
    Route::prefix('api')->group(function () {
        // Weather API
        Route::get('/current-weather', [WeatherController::class, 'getCurrentWeather'])->name('api.weather.current');
        Route::get('/weather-forecast', [WeatherController::class, 'getWeatherForecast'])->name('api.weather.forecast');
        Route::get('/weather-historical', [WeatherController::class, 'getHistoricalData'])->name('api.weather.historical');
        
        // Map API
        Route::get('/kecamatan-data', [MapController::class, 'getKecamatanData'])->name('api.map.kecamatan');
        Route::get('/locations-all', [MapController::class, 'getAllLocations'])->name('api.locations.all');
        Route::get('/flood-data', [MapController::class, 'getFloodData'])->name('api.flood.data');
        
        // Live Map API Routes
        Route::get('/map/live-data', [MapController::class, 'getLiveMapData'])->name('api.map.live.data');
        Route::get('/map/kecamatan/{id}/live', [MapController::class, 'getKecamatanLiveData'])->name('api.map.kecamatan.live');
        Route::get('/map/rainfall/latest', [MapController::class, 'getLatestRainfall'])->name('api.map.rainfall.latest');
        Route::get('/map/alerts/active', [MapController::class, 'getActiveAlerts'])->name('api.map.alerts.active');
        Route::get('/map/stations/status', [MapController::class, 'getStationsStatus'])->name('api.map.stations.status');
        Route::get('/map/weather/current', [MapController::class, 'getCurrentMapWeather'])->name('api.map.weather.current');
        Route::get('/map/coordinates/convert', [MapController::class, 'convertCoordinates'])->name('api.map.coordinates.convert');
        
        // Prediction API
        Route::post('/predict/knn', [PredictionController::class, 'apiKnnPredict'])->name('api.predict.knn');
        Route::get('/predict/history/{userId}', [PredictionController::class, 'apiHistory'])->name('api.predict.history');
        
        // Data API
        Route::get('/rainfall-stats', [HistoricalDataController::class, 'getRainfallStats'])->name('api.rainfall.stats');
        Route::get('/flood-risk-stats', [HistoricalDataController::class, 'getFloodRiskStats'])->name('api.flood.risk.stats');
        Route::get('/location-stats/{locationId}', [LocationController::class, 'getStats'])->name('api.location.stats');
    });
    
    // ==================== SETTINGS & PROFILE ====================
    Route::prefix('settings')->group(function () {
        Route::get('/profile', function () {
            return view('settings.profile');
        })->name('settings.profile');
        
        Route::get('/notifications', function () {
            return view('settings.notifications');
        })->name('settings.notifications');
        
        Route::get('/system', function () {
            return view('settings.system');
        })->name('settings.system');
    });
    
    // ==================== REPORTS & ANALYTICS ====================
    Route::prefix('reports')->group(function () {
        Route::get('/rainfall', function () {
            return view('reports.rainfall');
        })->name('reports.rainfall');
        
        Route::get('/flood-risk', function () {
            return view('reports.flood-risk');
        })->name('reports.flood-risk');
        
        Route::get('/prediction-accuracy', function () {
            return view('reports.prediction-accuracy');
        })->name('reports.prediction-accuracy');
        
        Route::get('/monthly-summary', function () {
            return view('reports.monthly-summary');
        })->name('reports.monthly-summary');
        
        Route::get('/map-live', function () {
            return view('reports.map-live');
        })->name('reports.map.live');
        
        Route::get('/kecamatan-rainfall', function () {
            return view('reports.kecamatan-rainfall');
        })->name('reports.kecamatan.rainfall');
        
        Route::get('/flood-alerts-log', function () {
            return view('reports.flood-alerts-log');
        })->name('reports.flood.alerts.log');
    });
});

// ==================== FALLBACK ROUTE ====================
Route::fallback(function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
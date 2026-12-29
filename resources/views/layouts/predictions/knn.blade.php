<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyCast Intelligence</title>
    
    <!-- Performance Preloads -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@300;400;500;700&display=swap" as="style">
    <link rel="preload" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" as="style">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
        :root {
            --google-blue: #1a73e8;
            --google-green: #0d652d;
            --google-yellow: #f9ab00;
            --google-red: #d93025;
            --google-gray: #5f6368;
            --google-bg: #f8f9fa;
        }
        
        body {
            font-family: 'Google Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, #e3f2fd 0%, #f8f9fa 100%);
            min-height: 100vh;
        }
        
        .google-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border: 1px solid #dadce0;
            transition: all 0.3s ease;
        }
        
        .google-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        
        .weather-icon {
            font-size: 48px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .sun-animation {
            animation: sunPulse 2s infinite alternate;
        }
        
        @keyframes sunPulse {
            from { filter: drop-shadow(0 0 10px rgba(249, 171, 0, 0.3)); }
            to { filter: drop-shadow(0 0 20px rgba(249, 171, 0, 0.6)); }
        }
        
        .cloud-animation {
            animation: cloudMove 20s linear infinite;
        }
        
        @keyframes cloudMove {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .temperature-gradient {
            background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .progress-animation {
            animation: progressFill 1.5s ease-out forwards;
        }
        
        @keyframes progressFill {
            from { width: 0; }
            to { width: var(--progress-width); }
        }
        
        .glow-effect {
            box-shadow: 0 0 20px rgba(26, 115, 232, 0.2);
        }
        
        .card-enter {
            animation: cardSlideIn 0.5s ease-out forwards;
        }
        
        @keyframes cardSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .pulse-effect {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(26, 115, 232, 0); }
            100% { box-shadow: 0 0 0 0 rgba(26, 115, 232, 0); }
        }
        
        .wind-animation {
            animation: windBlow 3s ease-in-out infinite;
        }
        
        @keyframes windBlow {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(5deg); }
            75% { transform: rotate(-5deg); }
        }
        
        /* Rain animation */
        .rain-drop {
            position: absolute;
            top: -20px;
            width: 1px;
            height: 20px;
            background: linear-gradient(to bottom, transparent, #1a73e8, transparent);
            animation: rainFall linear infinite;
        }
        
        @keyframes rainFall {
            0% { top: -20px; opacity: 1; }
            100% { top: 100px; opacity: 0; }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #dadce0;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--google-blue);
        }
        
        /* Interactive elements */
        .interactive-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .interactive-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .weather-stat-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .weather-stat-card:hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        /* Loading animation */
        .loading-spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="text-gray-800">
    
    <!-- Google-style Navigation -->
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center">
                        <span class="material-icons-round text-white text-xl">cloud</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-medium text-gray-900">SkyCast Intelligence</h1>
                        <p class="text-xs text-gray-500">Sistem Prediksi Curah Hujan Di Bandar Lampung</p>
                    </div>
                </div>
                
                <!-- Navigation - Hanya Dashboard -->
                <div class="flex items-center space-x-6">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition">
                        <span class="material-icons-round text-xl">home</span>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Current Weather (Google Style) -->
            <div class="lg:col-span-2">
                <!-- Current Weather Card -->
                <div class="google-card p-8 mb-8 card-enter">
                    <div class="flex flex-col lg:flex-row items-center lg:items-start justify-between">
                        <!-- Location & Date -->
                        <div class="mb-6 lg:mb-0 lg:mr-8">
                            <div class="flex items-center space-x-2 mb-4">
                                <span class="material-icons-round text-blue-600">location_on</span>
                                <h2 class="text-2xl font-medium">{{ $predictionResult['district'] ?? 'Bandar Lampung' }}</h2>
                            </div>
                            <p class="text-gray-600 mb-2">{{ date('l, d F Y', strtotime($predictionResult['prediction_date'] ?? 'now')) }}</p>
                            <p class="text-gray-500 text-sm">Terakhir diperbarui: Baru saja</p>
                        </div>
                        
                        <!-- Temperature & Condition -->
                        <div class="text-center lg:text-right">
                            @if(isset($predictionResult))
                                <!-- Animated Weather Icon -->
                                <div class="mb-4 relative">
                                    @php
                                        // Tentukan kondisi cuaca berdasarkan kombinasi faktor
                                        $rainfall = $predictionResult['rainfall_prediction'] ?? 0;
                                        $temperature = $predictionResult['temperature'] ?? 28;
                                        $humidity = $predictionResult['humidity'] ?? 75;
                                        $cloudCover = isset($predictionResult['cloud_cover']) ? $predictionResult['cloud_cover'] : 50;
                                        
                                        // Logika untuk menentukan kondisi cuaca
                                        if ($rainfall <= 0.1) {
                                            if ($temperature > 30 && $humidity < 70 && $cloudCover < 30) {
                                                // Cerah panas
                                                $weatherCondition = 'Cerah Panas';
                                                $weatherIcon = '☀️';
                                                $weatherClass = 'sun-animation text-6xl text-red-500';
                                                $weatherColor = 'text-red-500';
                                            } elseif ($temperature > 25 && $cloudCover > 70) {
                                                // Berawan
                                                $weatherCondition = 'Berawan';
                                                $weatherIcon = '☁️';
                                                $weatherClass = 'text-6xl text-gray-400 cloud-animation';
                                                $weatherColor = 'text-gray-600';
                                            } elseif ($temperature < 22 && $humidity > 80) {
                                                // Dingin berkabut
                                                $weatherCondition = 'Dingin Berkabut';
                                                $weatherIcon = '🌫️';
                                                $weatherClass = 'text-6xl text-gray-300';
                                                $weatherColor = 'text-gray-500';
                                            } else {
                                                // Cerah biasa
                                                $weatherCondition = 'Cerah';
                                                $weatherIcon = '⛅';
                                                $weatherClass = 'text-6xl text-yellow-500';
                                                $weatherColor = 'text-yellow-600';
                                            }
                                        } elseif ($rainfall <= 5) {
                                            // Hujan ringan
                                            $weatherCondition = 'Hujan Ringan';
                                            $weatherIcon = '🌦️';
                                            $weatherClass = 'text-6xl text-blue-400';
                                            $weatherColor = 'text-blue-500';
                                        } elseif ($rainfall <= 20) {
                                            // Hujan sedang
                                            $weatherCondition = 'Hujan Sedang';
                                            $weatherIcon = '🌧️';
                                            $weatherClass = 'text-6xl text-blue-500';
                                            $weatherColor = 'text-blue-600';
                                        } else {
                                            // Hujan lebat
                                            $weatherCondition = 'Hujan Lebat';
                                            $weatherIcon = '⛈️';
                                            $weatherClass = 'text-6xl text-blue-700';
                                            $weatherColor = 'text-blue-800';
                                        }
                                    @endphp
                                    
                                    <div class="weather-icon {{ $weatherClass }}">
                                        {{ $weatherIcon }}
                                    </div>
                                    
                                    <!-- Tambahkan animasi hujan jika kondisi hujan -->
                                    @if(str_contains($weatherCondition, 'Hujan'))
                                    <div id="rain-animation" class="absolute top-0 left-0 w-full h-full pointer-events-none"></div>
                                    @endif
                                </div>
                                
                                <div class="temperature-gradient text-7xl font-light mb-2">
                                    {{ $predictionResult['temperature'] ?? '--' }}°
                                </div>
                                <p class="text-xl {{ $weatherColor ?? 'text-gray-600' }} font-medium mb-1">{{ $weatherCondition ?? '--' }}</p>
                                <p class="text-gray-500">
                                    @if(isset($predictionResult['rainfall_prediction']))
                                    Curah hujan: {{ $predictionResult['rainfall_prediction'] }} mm |
                                    @endif
                                    @if(isset($predictionResult['feels_like']))
                                    Terasa seperti {{ $predictionResult['feels_like'] }}°
                                    @elseif(isset($predictionResult['temperature']))
                                    Terasa seperti {{ round($predictionResult['temperature'] + (($predictionResult['humidity'] ?? 75) > 80 ? 2 : 0), 1) }}°
                                    @endif
                                </p>
                            @else
                                <!-- Default/Placeholder -->
                                <div class="weather-icon sun-animation text-6xl text-yellow-500 mb-4">
                                    ☀️
                                </div>
                                <div class="text-7xl font-light text-gray-300 mb-2">--°</div>
                                <p class="text-xl text-gray-400">Masukkan data untuk melihat prediksi</p>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Weather Details Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 pt-8 border-t border-gray-100">
                        <div class="weather-stat-card text-center p-4 rounded-xl bg-blue-50 interactive-card">
                            <span class="material-icons-round text-blue-600 text-2xl mb-2">water_drop</span>
                            <p class="text-sm text-gray-600">Kelembaban</p>
                            <p class="text-2xl font-medium">{{ $predictionResult['humidity'] ?? '--' }}%</p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if(isset($predictionResult['humidity']))
                                    @if($predictionResult['humidity'] > 80)
                                        Sangat lembab
                                    @elseif($predictionResult['humidity'] > 60)
                                        Nyaman
                                    @else
                                        Kering
                                    @endif
                                @endif
                            </p>
                        </div>
                        
                        <div class="weather-stat-card text-center p-4 rounded-xl bg-green-50 interactive-card">
                            <span class="material-icons-round text-green-600 text-2xl mb-2 wind-animation">air</span>
                            <p class="text-sm text-gray-600">Kecepatan Angin</p>
                            <p class="text-2xl font-medium">{{ $predictionResult['wind_speed'] ?? ($predictionResult['avg_distance'] ?? '--') }} km/jam</p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if(isset($predictionResult['wind_speed']) || isset($predictionResult['avg_distance']))
                                    @php
                                        $windSpeed = $predictionResult['wind_speed'] ?? $predictionResult['avg_distance'] ?? 0;
                                    @endphp
                                    @if($windSpeed > 20)
                                        Angin kencang
                                    @elseif($windSpeed > 10)
                                        Angin sedang
                                    @else
                                        Angin sepoi
                                    @endif
                                @endif
                            </p>
                        </div>
                        
                        <div class="weather-stat-card text-center p-4 rounded-xl bg-purple-50 interactive-card">
                            <span class="material-icons-round text-purple-600 text-2xl mb-2">umbrella</span>
                            <p class="text-sm text-gray-600">Curah Hujan</p>
                            <p class="text-2xl font-medium">{{ $predictionResult['rainfall_prediction'] ?? '--' }} mm</p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if(isset($predictionResult['rainfall_prediction']))
                                    @if($predictionResult['rainfall_prediction'] > 20)
                                        Hujan lebat
                                    @elseif($predictionResult['rainfall_prediction'] > 5)
                                        Hujan sedang
                                    @elseif($predictionResult['rainfall_prediction'] > 0.1)
                                        Hujan ringan
                                    @else
                                        Tidak hujan
                                    @endif
                                @endif
                            </p>
                        </div>
                        
                        <div class="weather-stat-card text-center p-4 rounded-xl bg-yellow-50 interactive-card">
                            <span class="material-icons-round text-yellow-600 text-2xl mb-2">cloud</span>
                            <p class="text-sm text-gray-600">Tutupan Awan</p>
                            <p class="text-2xl font-medium">
                                @php
                                    if (isset($predictionResult['cloud_cover'])) {
                                        echo $predictionResult['cloud_cover'] . '%';
                                    } elseif (isset($predictionResult['humidity'])) {
                                        if ($predictionResult['humidity'] > 80) {
                                            echo '80%';
                                        } elseif ($predictionResult['humidity'] < 50) {
                                            echo '20%';
                                        } else {
                                            echo '50%';
                                        }
                                    } else {
                                        echo '--';
                                    }
                                @endphp
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                @if(isset($predictionResult['cloud_cover']) || isset($predictionResult['humidity']))
                                    @php
                                        $cloudCover = isset($predictionResult['cloud_cover']) 
                                            ? $predictionResult['cloud_cover'] 
                                            : (isset($predictionResult['humidity']) 
                                                ? ($predictionResult['humidity'] > 80 
                                                    ? 80 
                                                    : ($predictionResult['humidity'] < 50 
                                                        ? 20 
                                                        : 50
                                                    )
                                                ) 
                                                : 50
                                            );
                                    @endphp
                                    @if($cloudCover > 70)
                                        Sebagian besar berawan
                                    @elseif($cloudCover > 30)
                                        Sebagian berawan
                                    @else
                                        Sebagian besar cerah
                                    @endif
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Hourly Forecast - VERSI DIPERBAIKI -->
                <div class="google-card p-8 mb-8">
                    <h3 class="text-xl font-medium mb-6 flex items-center">
                        <span class="material-icons-round text-blue-600 mr-2">schedule</span>
                        Prakiraan Per Jam
                    </h3>
                    
                    <div class="flex overflow-x-auto pb-4 space-x-4">
                        @for($hour = 0; $hour < 24; $hour += 3)
                            @php
                                if (isset($predictionResult)) {
                                    // VARIASI REALISTIK - TIDAK SELALU HUJAN
                                    $currentCondition = $weatherCondition ?? 'Cerah';
                                    $baseTemp = $predictionResult['temperature'] ?? 28;
                                    $baseRainfall = $predictionResult['rainfall_prediction'] ?? 0;
                                    
                                    // HITUNG SUHU BERDASARKAN JAM
                                    $hourTemp = $baseTemp;
                                    if ($hour < 6) {
                                        $hourTemp -= 3; // PAGI BUTA DINGIN
                                    } elseif ($hour >= 6 && $hour <= 10) {
                                        $hourTemp -= 1; // PAGI
                                    } elseif ($hour >= 11 && $hour <= 14) {
                                        $hourTemp += 2; // SIANG PANAS
                                    } elseif ($hour >= 15 && $hour <= 18) {
                                        $hourTemp += 1; // SORE
                                    } else {
                                        $hourTemp -= 2; // MALAM
                                    }
                                    $hourTemp = round($hourTemp, 1);
                                    
                                    // HITUNG CURAH HUJAN BERDASARKAN KONDISI DAN JAM
                                    $hourRainfall = 0;
                                    
                                    if (str_contains($currentCondition, 'Hujan')) {
                                        // JIKA KONDISI HUJAN, TAPI TIDAK SEMUA JAM HUJAN
                                        if ($hour >= 10 && $hour <= 16) {
                                            // SIANG-SORE: HUJAN DENGAN INTENSITAS TINGGI
                                            $hourRainfall = $baseRainfall * 0.8;
                                        } elseif ($hour >= 17 && $hour <= 20) {
                                            // SORE-MALAM: HUJAN RINGAN
                                            $hourRainfall = $baseRainfall * 0.3;
                                        } else {
                                            // PAGI DAN TENGAH MALAM: HAMPIR TIDAK HUJAN
                                            $hourRainfall = $baseRainfall * 0.1;
                                        }
                                    } elseif ($currentCondition == 'Berawan') {
                                        // BERAWAN: MUNGKIN HUJAN RINGAN DI SORE
                                        if ($hour >= 14 && $hour <= 18) {
                                            $hourRainfall = 0.5;
                                        }
                                    } else {
                                        // CERAH: TIDAK HUJAN
                                        $hourRainfall = 0.0;
                                    }
                                    
                                    $hourRainfall = round($hourRainfall, 1);
                                    
                                    // TENTUKAN IKON BERDASARKAN JAM DAN KONDISI
                                    if ($hourRainfall <= 0.1) {
                                        // TIDAK HUJAN
                                        if ($hour >= 6 && $hour <= 18) {
                                            $hourIcon = '☀️';
                                            $iconColor = 'text-yellow-500';
                                        } else {
                                            $hourIcon = '🌙';
                                            $iconColor = 'text-indigo-400';
                                        }
                                    } elseif ($hourRainfall <= 5) {
                                        $hourIcon = '🌦️';
                                        $iconColor = 'text-blue-400';
                                    } elseif ($hourRainfall <= 20) {
                                        $hourIcon = '🌧️';
                                        $iconColor = 'text-blue-500';
                                    } else {
                                        $hourIcon = '⛈️';
                                        $iconColor = 'text-blue-700';
                                    }
                                } else {
                                    $hourTemp = '--';
                                    $hourRainfall = 0;
                                    $hourIcon = '☀️';
                                    $iconColor = 'text-gray-400';
                                }
                            @endphp
                            
                            <div class="interactive-card flex-shrink-0 w-24 text-center p-4 rounded-xl bg-gray-50 hover:bg-blue-50 transition">
                                <p class="font-medium">{{ sprintf('%02d:00', $hour) }}</p>
                                <div class="my-3 text-3xl {{ $iconColor }}">
                                    {{ $hourIcon }}
                                </div>
                                <p class="text-2xl font-light">{{ $hourTemp }}°</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $hourRainfall > 0.1 ? $hourRainfall.' mm' : 'Tidak hujan' }}
                                </p>
                            </div>
                        @endfor
                    </div>
                    
                    <!-- KETERANGAN POLA CUACA -->
                    @if(isset($predictionResult))
                    <div class="mt-4 text-sm text-gray-600">
                        <p class="flex items-center">
                            <span class="material-icons-round text-sm mr-2">info</span>
                            <span>
                                @if(str_contains($weatherCondition ?? '', 'Hujan'))
                                Pola hujan: Intensitas tinggi pada siang-sore (10:00-16:00), berkurang pada malam hari.
                                @elseif(($weatherCondition ?? '') == 'Berawan')
                                Pola berawan: Kemungkinan hujan ringan sore hingga petang (14:00-20:00).
                                @else
                                Pola cerah: Hujan sangat kecil kemungkinannya, cerah sepanjang hari.
                                @endif
                            </span>
                        </p>
                    </div>
                    @endif
                </div>
                
                <!-- Air Quality & Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Air Quality -->
                    <div class="google-card p-6 interactive-card">
                        <h3 class="text-lg font-medium mb-4 flex items-center">
                            <span class="material-icons-round text-green-600 mr-2">eco</span>
                            Kualitas Udara
                        </h3>
                        <div class="flex flex-wrap items-center justify-between mb-4 gap-4">
                            <div>
                                @php
                                    // Hitung kualitas udara berdasarkan kondisi
                                    if (isset($predictionResult)) {
                                        if (isset($weatherCondition)) {
                                            if ($weatherCondition == 'Cerah Panas') {
                                                $aqi = 55;
                                                $aqiText = 'Sedang';
                                                $aqiColor = 'from-yellow-400 to-yellow-500';
                                                $aqiLevel = 'Kualitas udara sedang';
                                            } elseif (str_contains($weatherCondition, 'Hujan')) {
                                                $aqi = 35;
                                                $aqiText = 'Baik';
                                                $aqiColor = 'from-green-400 to-green-500';
                                                $aqiLevel = 'Kualitas udara baik';
                                            } else {
                                                $aqi = 42;
                                                $aqiText = 'Baik';
                                                $aqiColor = 'from-green-400 to-green-500';
                                                $aqiLevel = 'Kualitas udara baik';
                                            }
                                        } else {
                                            $aqi = 42;
                                            $aqiText = 'Baik';
                                            $aqiColor = 'from-green-400 to-green-500';
                                            $aqiLevel = 'Kualitas udara baik';
                                        }
                                    } else {
                                        $aqi = 42;
                                        $aqiText = 'Baik';
                                        $aqiColor = 'from-green-400 to-green-500';
                                        $aqiLevel = 'Kualitas udara baik';
                                    }
                                @endphp
                                <p class="text-3xl font-light">{{ $aqiText }}</p>
                                <p class="text-gray-500 text-sm">{{ $aqiLevel }}</p>
                            </div>
                            <div class="w-16 h-16 rounded-full bg-gradient-to-r {{ $aqiColor }} flex items-center justify-center text-white text-2xl">
                                {{ $aqi }}
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span>PM2.5</span>
                                <span class="font-medium">{{ round($aqi * 0.35, 1) }} μg/m³</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>PM10</span>
                                <span class="font-medium">{{ round($aqi * 0.57, 1) }} μg/m³</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>O₃</span>
                                <span class="font-medium">{{ round($aqi * 0.76, 1) }} μg/m³</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sun & Moon -->
                    <div class="google-card p-6 interactive-card">
                        <h3 class="text-lg font-medium mb-4 flex items-center">
                            <span class="material-icons-round text-yellow-600 mr-2">wb_sunny</span>
                            Matahari & Bulan
                        </h3>
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center gap-6">
                                <div class="flex items-center min-w-[140px]">
                                    <span class="material-icons-round text-yellow-500 mr-3">sunrise</span>
                                    <div>
                                        <p class="text-sm text-gray-500">Terbit Matahari</p>
                                        <p class="font-medium">05:45</p>
                                    </div>
                                </div>
                                <div class="flex items-center min-w-[140px]">
                                    <span class="material-icons-round text-indigo-500 mr-3">nightlight</span>
                                    <div>
                                        <p class="text-sm text-gray-500">Tenggelam Matahari</p>
                                        <p class="font-medium">18:15</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center justify-between pt-4 border-t border-gray-100 gap-4">
                                <div class="flex items-center min-w-[140px]">
                                    <span class="material-icons-round text-gray-600 mr-3">dark_mode</span>
                                    <div>
                                        <p class="text-sm text-gray-500">Fase Bulan</p>
                                        @php
                                            $moonPhases = ['Bulan Baru', 'Sabit Awal', 'Perempat Pertama', 'Cembung Awal', 'Bulan Purnama', 'Cembung Akhir', 'Perempat Akhir', 'Sabit Akhir'];
                                            $currentMoonPhase = $moonPhases[date('j') % 8];
                                            $moonIcons = ['🌑', '🌒', '🌓', '🌔', '🌕', '🌖', '🌗', '🌘'];
                                            $currentMoonIcon = $moonIcons[date('j') % 8];
                                        @endphp
                                        <p class="font-medium">{{ $currentMoonPhase }}</p>
                                    </div>
                                </div>
                                <div class="text-3xl ml-auto sm:ml-0">{{ $currentMoonIcon }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Prediction Form & Results -->
            <div class="space-y-8">
                <!-- Prediction Form Card -->
                <div class="google-card p-8">
                    <h3 class="text-xl font-medium mb-6 flex items-center">
                        <span class="material-icons-round text-blue-600 mr-2">calculate</span>
                        Prediksi Cuaca
                    </h3>
                    
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r">
                            <div class="flex">
                                <span class="material-icons-round text-red-500 mr-3">error</span>
                                <div>
                                    <p class="text-red-700 font-medium">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r">
                            <div class="flex">
                                <span class="material-icons-round text-green-500 mr-3">check_circle</span>
                                <div>
                                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('predictions.knn.process') }}" id="prediction-form" class="space-y-6">
                        @csrf
                        
                        <!-- Date Picker -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="material-icons-round text-blue-600 text-base align-middle mr-1">today</span>
                                Tanggal Prediksi
                            </label>
                            <input type="date" 
                                   name="prediction_date" 
                                   id="prediction_date"
                                   value="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                   required>
                        </div>
                        
                        <!-- District Select - Semua Kecamatan Bandar Lampung -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="material-icons-round text-green-600 text-base align-middle mr-1">place</span>
                                Kecamatan
                            </label>
                            <select name="district" 
                                    id="district"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                    required>
                                <option value="">Pilih Kecamatan</option>
                                @foreach(($districts ?? ['Tanjung Karang Pusat', 'Tanjung Karang Barat', 'Tanjung Karang Timur', 'Teluk Betung Utara', 'Teluk Betung Selatan', 'Teluk Betung Barat', 'Teluk Betung Timur', 'Panjang', 'Kedaton', 'Sukarame', 'Sukabumi', 'Kemiling', 'Rajabasa', 'Tanjung Senang', 'Labuhan Ratu', 'Langkapura', 'Bumi Waras', 'Way Halim', 'Enggal', 'Kedamaian']) as $district)
                                    <option value="{{ $district }}" {{ old('district', $predictionResult['district'] ?? '') == $district ? 'selected' : '' }}>{{ $district }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Parameter Input KNN (Opsional - otomatis dari baseline historis BMKG 2025 jika dikosongkan) -->
                        <div class="p-4 bg-blue-50/60 border border-blue-100 rounded-xl space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-blue-800">Parameter Fitur KNN (Opsional)</span>
                                <span class="text-[11px] text-blue-600">Kosongkan = baseline BMKG 2025</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Suhu (°C)</label>
                                    <input type="number" step="0.1" min="15" max="45" name="temperature"
                                           value="{{ old('temperature') }}"
                                           placeholder="Auto (~28°C)"
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Kelembaban (%)</label>
                                    <input type="number" step="0.1" min="20" max="100" name="humidity"
                                           value="{{ old('humidity') }}"
                                           placeholder="Auto (~82%)"
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Angin (km/jam)</label>
                                    <input type="number" step="0.1" min="0" max="100" name="wind_speed"
                                           value="{{ old('wind_speed') }}"
                                           placeholder="Auto (~7 km/j)"
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Nilai K</label>
                                    <select name="k_value" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        @foreach([3, 5, 7, 9] as $kOpt)
                                            <option value="{{ $kOpt }}" {{ old('k_value', $predictionResult['k'] ?? 5) == $kOpt ? 'selected' : '' }}>K = {{ $kOpt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" 
                                id="submit-btn"
                                class="w-full py-4 bg-gradient-to-r from-blue-600 to-blue-800 text-white font-medium rounded-xl hover:from-blue-700 hover:to-blue-900 transition-all duration-300 flex items-center justify-center space-x-3 glow-effect">
                            <span class="material-icons-round">bolt</span>
                            <span>Dapatkan Prediksi Cuaca</span>
                        </button>
                        
                        <!-- Reset Button -->
                        <button type="button" 
                                onclick="resetForm()"
                                class="w-full py-3 border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition flex items-center justify-center space-x-2">
                            <span class="material-icons-round text-base">refresh</span>
                            <span>Reset Form</span>
                        </button>
                    </form>
                    
                    <!-- Quick Weather Tips -->
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h4 class="text-lg font-medium mb-4 flex items-center">
                            <span class="material-icons-round text-blue-500 mr-2">tips_and_updates</span>
                            Tips Cuaca Cepat
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg">
                                <span class="material-icons-round text-blue-600 text-sm mt-0.5">wb_sunny</span>
                                <div>
                                    <p class="text-sm font-medium text-blue-800">Hari Cerah</p>
                                    <p class="text-xs text-blue-600">Pakai tabir surya dan tetap terhidrasi</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                                <span class="material-icons-round text-gray-600 text-sm mt-0.5">cloud</span>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">Cuaca Berawan</p>
                                    <p class="text-xs text-gray-600">Sempurna untuk aktivitas luar ruangan</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg">
                                <span class="material-icons-round text-green-600 text-sm mt-0.5">umbrella</span>
                                <div>
                                    <p class="text-sm font-medium text-green-800">Hari Hujan</p>
                                    <p class="text-xs text-green-600">Bawa payung dan berkendara dengan hati-hati</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Prediction Results Card -->
                @if(isset($predictionResult))
                <div class="google-card p-8 animate__animated animate__fadeInUp">
                    <h3 class="text-xl font-medium mb-6 flex items-center">
                        <span class="material-icons-round text-green-600 mr-2">insights</span>
                        Hasil Prediksi
                    </h3>
                    
                    <!-- Confidence Meter -->
                    <div class="mb-8">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-gray-600">Tingkat Kepercayaan Algoritma</span>
                            <span class="font-medium {{ isset($predictionResult['confidence']) && $predictionResult['confidence'] > 70 ? 'text-green-600' : (isset($predictionResult['confidence']) && $predictionResult['confidence'] > 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ $predictionResult['confidence'] ?? '0' }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            @php
                                $confidenceWidth = isset($predictionResult['confidence']) ? $predictionResult['confidence'] : 0;
                            @endphp
                            <div class="h-2.5 rounded-full 
                                @if($confidenceWidth > 70) bg-gradient-to-r from-green-500 to-green-600
                                @elseif($confidenceWidth > 50) bg-gradient-to-r from-yellow-500 to-yellow-600
                                @else bg-gradient-to-r from-red-500 to-red-600
                                @endif progress-animation"
                                 style="--progress-width: {{ $confidenceWidth }}%"></div>
                        </div>
                    </div>
                    
                    <!-- KNN Details -->
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <span class="text-gray-600">Nilai K</span>
                            <span class="font-bold text-blue-700">{{ $predictionResult['k'] ?? $predictionResult['k_value'] ?? 5 }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <span class="text-gray-600">Data Latihan</span>
                            <span class="font-bold text-green-700">{{ $predictionResult['training_samples'] ?? $predictionResult['training_data_count'] ?? '0' }} data</span>
                        </div>
                        
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <span class="text-gray-600">Jarak Rata-rata</span>
                            <span class="font-bold text-purple-700">{{ isset($predictionResult['avg_distance']) ? number_format($predictionResult['avg_distance'], 3) : '0.000' }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                            <span class="text-gray-600">Kondisi Cuaca</span>
                            <span class="font-bold {{ $weatherColor ?? 'text-gray-700' }}">{{ $weatherCondition ?? '--' }}</span>
                        </div>
                    </div>
                    
                    <!-- Recommendation -->
                    <div class="mt-8 p-4 rounded-xl border-l-4
                        @if($weatherCondition == 'Cerah' || $weatherCondition == 'Cerah Panas') bg-gradient-to-r from-yellow-50 to-green-50 border-green-500
                        @elseif($weatherCondition == 'Berawan') bg-gradient-to-r from-blue-50 to-gray-50 border-blue-400
                        @elseif($weatherCondition == 'Dingin Berkabut') bg-gradient-to-r from-gray-50 to-blue-50 border-gray-500
                        @elseif($weatherCondition == 'Hujan Ringan') bg-gradient-to-r from-blue-50 to-indigo-50 border-blue-500
                        @elseif($weatherCondition == 'Hujan Sedang') bg-gradient-to-r from-indigo-50 to-purple-50 border-indigo-500
                        @elseif($weatherCondition == 'Hujan Lebat') bg-gradient-to-r from-red-50 to-pink-50 border-red-500
                        @else bg-gradient-to-r from-gray-50 to-gray-100 border-gray-400
                        @endif">
                        <div class="flex">
                            <span class="material-icons-round 
                                @if($weatherCondition == 'Cerah' || $weatherCondition == 'Cerah Panas') text-green-600
                                @elseif($weatherCondition == 'Berawan') text-blue-500
                                @elseif($weatherCondition == 'Dingin Berkabut') text-gray-600
                                @elseif($weatherCondition == 'Hujan Ringan') text-blue-600
                                @elseif($weatherCondition == 'Hujan Sedang') text-indigo-600
                                @elseif($weatherCondition == 'Hujan Lebat') text-red-600
                                @else text-gray-600
                                @endif mr-3">lightbulb</span>
                            <div>
                                <p class="font-medium 
                                    @if($weatherCondition == 'Cerah' || $weatherCondition == 'Cerah Panas') text-green-800
                                    @elseif($weatherCondition == 'Berawan') text-blue-800
                                    @elseif($weatherCondition == 'Dingin Berkabut') text-gray-800
                                    @elseif($weatherCondition == 'Hujan Ringan') text-blue-800
                                    @elseif($weatherCondition == 'Hujan Sedang') text-indigo-800
                                    @elseif($weatherCondition == 'Hujan Lebat') text-red-800
                                    @else text-gray-800
                                    @endif mb-1">Rekomendasi</p>
                                <p class="
                                    @if($weatherCondition == 'Cerah' || $weatherCondition == 'Cerah Panas') text-green-700
                                    @elseif($weatherCondition == 'Berawan') text-blue-700
                                    @elseif($weatherCondition == 'Dingin Berkabut') text-gray-700
                                    @elseif($weatherCondition == 'Hujan Ringan') text-blue-700
                                    @elseif($weatherCondition == 'Hujan Sedang') text-indigo-700
                                    @elseif($weatherCondition == 'Hujan Lebat') text-red-700
                                    @else text-gray-700
                                    @endif text-sm">
                                    @if($weatherCondition == 'Cerah Panas')
                                        Hari yang cerah panas! Sempurna untuk aktivitas luar ruangan. Tetap terhidrasi! ☀️💧
                                    @elseif($weatherCondition == 'Cerah')
                                        Hari yang cerah indah! Sempurna untuk rencana luar ruangan. ⛅😊
                                    @elseif($weatherCondition == 'Berawan')
                                        Berawan tapi kering. Hari yang baik untuk berjalan atau aktivitas ringan. ☁️🚶
                                    @elseif($weatherCondition == 'Dingin Berkabut')
                                        Dingin dan berkabut. Hati-hati saat berkendara. 🌫️🚗
                                    @elseif($weatherCondition == 'Hujan Ringan')
                                        Diperkirakan hujan ringan. Bawa payung atau jas hujan. 🌦️☔
                                    @elseif($weatherCondition == 'Hujan Sedang')
                                        Hujan sedang. Pertimbangkan rencana dalam ruangan atau tunda aktivitas luar. 🌧️🏠
                                    @elseif($weatherCondition == 'Hujan Lebat')
                                        Peringatan hujan lebat! Tetap di dalam ruangan jika memungkinkan. Hindari area banjir. ⛈️⚠️
                                    @else
                                        Periksa peringatan cuaca lokal untuk pembaruan. 📢
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- Weather Info Card (when no prediction) -->
                <div class="google-card p-8">
                    <h3 class="text-xl font-medium mb-6 flex items-center">
                        <span class="material-icons-round text-blue-600 mr-2">info</span>
                        Informasi Cuaca
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <span class="material-icons-round text-blue-600">device_thermostat</span>
                                <div>
                                    <p class="font-medium text-blue-800">Suhu Rata-rata</p>
                                    <p class="text-blue-700">28-32°C di Bandar Lampung</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <span class="material-icons-round text-green-600">water_drop</span>
                                <div>
                                    <p class="font-medium text-green-800">Tingkat Kelembaban</p>
                                    <p class="text-green-700">Biasanya 70-85% di iklim tropis</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 bg-gradient-to-r from-yellow-50 to-amber-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <span class="material-icons-round text-yellow-600">wb_sunny</span>
                                <div>
                                    <p class="font-medium text-yellow-800">Musim Hujan</p>
                                    <p class="text-yellow-700">Oktober hingga Maret di Bandar Lampung</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-medium mb-3 text-gray-700">Butuh Prediksi?</h4>
                        <p class="text-sm text-gray-600 mb-4">Pilih kecamatan dan tanggal di atas untuk mendapatkan prediksi cuaca berbasis AI menggunakan algoritma KNN.</p>
                        <button onclick="scrollToForm()" 
                                class="w-full py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium rounded-xl hover:from-blue-600 hover:to-blue-700 transition flex items-center justify-center space-x-2">
                            <span class="material-icons-round">arrow_upward</span>
                            <span>Pergi ke Form Prediksi</span>
                        </button>
                    </div>
                </div>
                @endif
                
                <!-- Nearest Neighbors -->
                @if(isset($predictionResult) && isset($predictionResult['nearest_neighbors']) && count($predictionResult['nearest_neighbors']) > 0)
                <div class="google-card p-8">
                    <h3 class="text-xl font-medium mb-6 flex items-center">
                        <span class="material-icons-round text-purple-600 mr-2">group</span>
                        Tetangga Terdekat (Top {{ min(5, count($predictionResult['nearest_neighbors'])) }})
                    </h3>
                    
                    <div class="space-y-3">
                        @foreach(array_slice($predictionResult['nearest_neighbors'], 0, 5) as $index => $neighbor)
                        <div class="p-4 rounded-lg border border-gray-200 hover:border-blue-300 transition">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-medium mr-3">
                                        {{ $index + 1 }}
                                    </div>
                                    <div>
                                        <span class="font-medium block">Jarak: {{ number_format($neighbor['distance'] ?? 0, 4) }}</span>
                                        @if(!empty($neighbor['date']) || !empty($neighbor['source']))
                                        <span class="text-xs text-gray-500">{{ $neighbor['date'] ?? '' }} {{ !empty($neighbor['source']) ? '• ' . $neighbor['source'] : '' }}</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="text-sm font-medium {{ ($neighbor['rainfall'] ?? 0) > 5 ? 'text-blue-600' : 'text-gray-600' }}">
                                    {{ number_format($neighbor['rainfall'] ?? 0, 1) }} mm
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <span class="material-icons-round text-red-400 text-sm mr-1">thermostat</span>
                                    {{ number_format($neighbor['temperature'] ?? ($neighbor['temperature_c'] ?? 0), 1) }}°C
                                </div>
                                <div class="flex items-center">
                                    <span class="material-icons-round text-blue-300 text-sm mr-1">water_drop</span>
                                    {{ number_format($neighbor['humidity'] ?? ($neighbor['humidity_percent'] ?? 0), 1) }}%
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Floating Action Button -->
        <div class="fixed bottom-8 right-8">
            <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                    class="w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 transition flex items-center justify-center hover:scale-110 pulse-effect">
                <span class="material-icons-round text-2xl">arrow_upward</span>
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-12 py-6 border-t border-gray-200 text-center text-gray-500 text-sm">
        <p>© 2026 SkyCast Weather - Sistem Prediksi Cuaca Berbasis AI</p>
        <p class="mt-1">Bandar Lampung, Indonesia | Menggunakan Algoritma KNN untuk Prediksi</p>
    </footer>

    <!-- JavaScript for animations and form handling -->
    <script>
        // Animate elements on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.card-enter');
            elements.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    el.classList.add('animate__animated', 'animate__fadeInUp');
                }
            });
        }
        
        // Initialize animations
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
        
        // Add floating animation to weather icon
        document.querySelectorAll('.weather-icon').forEach(icon => {
            icon.style.animationDelay = Math.random() * 2 + 's';
        });
        
        // Create rain animation for rainy conditions
        @if(isset($predictionResult) && isset($weatherCondition) && str_contains($weatherCondition, 'Hujan'))
        document.addEventListener('DOMContentLoaded', function() {
            const rainContainer = document.getElementById('rain-animation');
            if (rainContainer) {
                // Clear any existing drops
                rainContainer.innerHTML = '';
                
                // Create multiple rain drops based on rainfall intensity
                const rainfall = {{ $predictionResult['rainfall_prediction'] ?? 0 }};
                const dropCount = Math.min(50, Math.floor(rainfall * 2));
                
                for (let i = 0; i < dropCount; i++) {
                    const drop = document.createElement('div');
                    drop.className = 'rain-drop';
                    drop.style.left = Math.random() * 100 + '%';
                    drop.style.animationDelay = Math.random() * 2 + 's';
                    drop.style.animationDuration = (0.5 + Math.random() * 1) + 's';
                    drop.style.opacity = 0.3 + Math.random() * 0.5;
                    rainContainer.appendChild(drop);
                }
            }
        });
        @endif
        
        // Interactive cards animation
        document.querySelectorAll('.interactive-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Auto-select current date
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('prediction_date');
            if (dateInput && !dateInput.value) {
                dateInput.value = new Date().toISOString().split('T')[0];
            }
        });
        
        // Form handling - SIMPLIFIED VERSION
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('prediction-form');
            const submitBtn = document.getElementById('submit-btn');
            
            if (form && submitBtn) {
                // Clean way to handle form submission
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent default first
                    
                    const district = document.getElementById('district').value;
                    const date = document.getElementById('prediction_date').value;
                    
                    // Validation
                    if (!district) {
                        alert('Silakan pilih kecamatan terlebih dahulu!');
                        document.getElementById('district').focus();
                        return;
                    }
                    
                    if (!date) {
                        alert('Silakan pilih tanggal prediksi!');
                        document.getElementById('prediction_date').focus();
                        return;
                    }
                    
                    // Show loading state
                    const originalHTML = submitBtn.innerHTML;
                    const originalText = submitBtn.querySelector('span:nth-child(2)')?.textContent || 'Dapatkan Prediksi Cuaca';
                    
                    submitBtn.innerHTML = `
                        <span class="material-icons-round loading-spinner">autorenew</span>
                        <span>Memproses...</span>
                    `;
                    submitBtn.disabled = true;
                    
                    // Disable other interactive elements
                    const resetBtn = form.querySelector('button[type="button"]');
                    if (resetBtn) resetBtn.disabled = true;
                    
                    // Add small delay to show loading animation, then submit
                    setTimeout(() => {
                        // Submit the form
                        form.submit();
                        
                        // Re-enable button after 8 seconds (safety timeout)
                        setTimeout(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalHTML;
                            if (resetBtn) resetBtn.disabled = false;
                        }, 8000);
                        
                    }, 200);
                });
            }
        });
        
        // Reset form function
        function resetForm() {
            const form = document.getElementById('prediction-form');
            if (form) {
                form.reset();
                document.getElementById('prediction_date').value = new Date().toISOString().split('T')[0];
                
                // Reset button state
                const submitBtn = document.getElementById('submit-btn');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                        <span class="material-icons-round">bolt</span>
                        <span>Dapatkan Prediksi Cuaca</span>
                    `;
                }
                
                // Reset other buttons
                const resetBtn = form.querySelector('button[type="button"]');
                if (resetBtn) resetBtn.disabled = false;
            }
        }
        
        // Scroll to form function
        function scrollToForm() {
            const form = document.querySelector('form');
            if (form) {
                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
        
        // Debug function
        function debugForm() {
            console.log('Form debug info:');
            console.log('District:', document.getElementById('district').value);
            console.log('Date:', document.getElementById('prediction_date').value);
            console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]')?.content);
        }
    </script>
</body>
</html>
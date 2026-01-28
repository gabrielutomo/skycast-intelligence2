<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SkyCast Intelligence</title>
    
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.35.0/dist/apexcharts.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --primary: #4F46E5;
            --secondary: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
            --info: #3B82F6;
            --dark: #1F2937;
            --light: #F9FAFB;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .navbar-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }
        
        .weather-icon-large {
            font-size: 4rem;
            background: linear-gradient(45deg, {{ $currentWeather['icon_color'] }}, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: float 3s ease-in-out infinite;
        }
        
        .rain-animation {
            position: relative;
            overflow: hidden;
        }
        
        .rain-animation::before {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(transparent, rgba(59, 130, 246, 0.1), transparent);
            animation: rain 2s linear infinite;
        }
        
        .risk-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(45deg, var(--primary), var(--info));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .gradient-text {
            background: linear-gradient(45deg, var(--primary), var(--info));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes rain {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        .floating-clouds {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .cloud {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(20px);
        }
        
        .clock {
            font-family: 'Courier New', monospace;
            font-size: 2rem;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <!-- Floating Clouds Background -->
    <div class="floating-clouds">
        <div class="cloud" style="top: 10%; left: 5%; width: 200px; height: 80px;"></div>
        <div class="cloud" style="top: 30%; right: 10%; width: 150px; height: 60px;"></div>
        <div class="cloud" style="bottom: 20%; left: 15%; width: 180px; height: 70px;"></div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-glass">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="#">
                <i class="fas fa-cloud-sun-rain me-2"></i>
                <span class="gradient-text">SkyCast Intelligence</span>
            </a>
            
            <div class="d-flex align-items-center">
                <!-- Live Clock -->
                <div class="clock text-white me-4">
                    <span id="live-clock">{{ date('H:i:s') }}</span>
                </div>
                
                <!-- User Info -->
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i>{{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Header Section -->
        <div class="row mb-4 animate__animated animate__fadeIn">
            <div class="col-12">
                <div class="glass-card p-4">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h1 class="gradient-text mb-2">SkyCast Dashboard</h1>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i> Bandar Lampung, Indonesia
                                <span class="mx-2">•</span>
                                <i class="fas fa-sync-alt me-1"></i> Updated: {{ $currentWeather['timestamp'] }}
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <!-- PERBAIKAN 1: Ganti route dengan URL langsung -->
                            <a href="/predictions/knn" class="btn btn-lg btn-primary me-2">
                                <i class="fas fa-calculator me-2"></i> Buat Prediksi
                            </a>
                            <a href="#" class="btn btn-lg btn-outline-primary">
                                <i class="fas fa-map-marked-alt me-2"></i> Peta Live
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Weather Card -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="glass-card p-4 h-100 rain-animation">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="me-4">
                                    <i class="fas fa-{{ $currentWeather['icon'] }} weather-icon-large"></i>
                                </div>
                                <div>
                                    <h1 class="display-2 fw-bold mb-0 gradient-text">
                                        {{ $currentWeather['temperature'] }}°C
                                    </h1>
                                    <p class="lead mb-1">{{ $currentWeather['description'] }}</p>
                                    <small class="text-muted">Terasa seperti {{ $currentWeather['feels_like'] }}°C</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <div class="text-center p-3 rounded-3" style="background: rgba(79, 70, 229, 0.1);">
                                        <i class="fas fa-tint fa-2x mb-2" style="color: #3B82F6;"></i>
                                        <h4 class="mb-0">{{ $currentWeather['humidity'] }}%</h4>
                                        <small class="text-muted">Kelembaban</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="text-center p-3 rounded-3" style="background: rgba(16, 185, 129, 0.1);">
                                        <i class="fas fa-wind fa-2x mb-2" style="color: #10B981;"></i>
                                        <h4 class="mb-0">{{ $currentWeather['wind_speed'] }} km/h</h4>
                                        <small class="text-muted">Angin {{ $currentWeather['wind_direction'] }}</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-3 rounded-3" style="background: rgba(239, 68, 68, 0.1);">
                                        <i class="fas fa-cloud-rain fa-2x mb-2" style="color: #EF4444;"></i>
                                        <h4 class="mb-0">{{ $currentWeather['precipitation'] }} mm</h4>
                                        <small class="text-muted">Curah Hujan</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-3 rounded-3" style="background: rgba(245, 158, 11, 0.1);">
                                        <i class="fas fa-sun fa-2x mb-2" style="color: #F59E0B;"></i>
                                        <h4 class="mb-0">{{ $currentWeather['uv_index'] }}</h4>
                                        <small class="text-muted">UV Index</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="glass-card p-4 h-100">
                    <h5 class="mb-3"><i class="fas fa-chart-line me-2"></i> Status Real-time</h5>
                    <div class="mb-3">
                        <small class="text-muted">Probabilitas Hujan</small>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-info" style="width: {{ $currentWeather['rain_probability'] }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <small>0%</small>
                            <small>{{ $currentWeather['rain_probability'] }}%</small>
                            <small>100%</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Intensitas Hujan</small>
                        <h4 class="fw-bold {{ $currentWeather['rain_intensity'] == 'Lebat' ? 'text-danger' : 'text-primary' }}">
                            {{ $currentWeather['rain_intensity'] }}
                        </h4>
                    </div>
                    <div>
                        <small class="text-muted">Kualitas Udara (AQI)</small>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar 
                                        {{ $currentWeather['aqi'] < 50 ? 'bg-success' : 
                                           ($currentWeather['aqi'] < 100 ? 'bg-warning' : 'bg-danger') }}" 
                                        style="width: {{ min($currentWeather['aqi'], 100) }}%">
                                    </div>
                                </div>
                            </div>
                            <span class="ms-2 fw-bold {{ $currentWeather['aqi'] < 50 ? 'text-success' : 
                                                           ($currentWeather['aqi'] < 100 ? 'text-warning' : 'text-danger') }}">
                                {{ $currentWeather['aqi'] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-3 animate__animated animate__fadeInUp">
                <div class="glass-card p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-calculator fa-3x gradient-text"></i>
                    </div>
                    <div class="stat-number">{{ $stats['total_predictions'] }}</div>
                    <p class="text-muted mb-0">Total Prediksi</p>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3 animate__animated animate__fadeInUp animate__delay-1s">
                <div class="glass-card p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x" style="color: #10B981;"></i>
                    </div>
                    <div class="stat-number">{{ $stats['user_count'] }}</div>
                    <p class="text-muted mb-0">Pengguna Aktif</p>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3 animate__animated animate__fadeInUp animate__delay-2s">
                <div class="glass-card p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-chart-line fa-3x" style="color: #3B82F6;"></i>
                    </div>
                    <div class="stat-number">{{ $stats['accuracy_rate'] }}%</div>
                    <p class="text-muted mb-0">Akurasi Sistem</p>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3 animate__animated animate__fadeInUp animate__delay-3s">
                <div class="glass-card p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-database fa-3x" style="color: #F59E0B;"></i>
                    </div>
                    <div class="stat-number">{{ $stats['total_rainfall_data'] }}</div>
                    <p class="text-muted mb-0">Data BMKG</p>
                </div>
            </div>
        </div>

        <!-- Charts & Data -->
        <div class="row mb-4">
            <!-- Monthly Rainfall Chart -->
            <div class="col-lg-8 mb-4">
                <div class="glass-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-chart-bar me-2"></i> Curah Hujan Bulanan (mm)</h5>
                        <div>
                            <span class="badge bg-primary me-2">2026</span>
                            <span class="badge bg-secondary">BMKG Data</span>
                        </div>
                    </div>
                    <div id="monthlyChart" style="height: 300px;"></div>
                </div>
            </div>

            <!-- High Risk Areas -->
            <div class="col-lg-4 mb-4">
                <div class="glass-card p-4 h-100">
                    <h5 class="mb-3"><i class="fas fa-exclamation-triangle me-2"></i> Area Risiko Tinggi</h5>
                    <div class="list-group list-group-flush">
                        @foreach($highRiskAreas as $area)
                        <div class="list-group-item border-0 px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $area['name'] }}</h6>
                                    <small class="text-muted">{{ $area['rainfall'] }} mm curah hujan</small>
                                </div>
                                <span class="risk-badge 
                                    {{ $area['alert'] == 'high' ? 'bg-danger' : 
                                       ($area['alert'] == 'medium' ? 'bg-warning' : 'bg-info') }}">
                                    {{ $area['risk'] }}% Risiko
                                </span>
                            </div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar 
                                    {{ $area['alert'] == 'high' ? 'bg-danger' : 
                                       ($area['alert'] == 'medium' ? 'bg-warning' : 'bg-info') }}" 
                                    style="width: {{ $area['risk'] }}%">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Predictions & Live Data -->
        <div class="row">
            <!-- Recent Predictions -->
            <div class="col-lg-8 mb-4">
                <div class="glass-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-history me-2"></i> Prediksi Terbaru</h5>
                        <!-- PERBAIKAN 2: Ganti route dengan URL langsung -->
                        <a href="/predictions/knn" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i> Prediksi Baru
                        </a>
                    </div>
                    @if($recentPredictions && $recentPredictions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Curah Hujan</th>
                                    <th>Risiko Banjir</th>
                                    <th>Akurasi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPredictions as $prediction)
                                <tr>
                                    <td>
                                        <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                        {{ $prediction->location_name ?? 'N/A' }}
                                    </td>
                                    <td>{{ isset($prediction->prediction_date) ? date('d/m/Y', strtotime($prediction->prediction_date)) : 'N/A' }}</td>
                                    <td>
                                        <span class="fw-bold">{{ $prediction->predicted_rainfall_mm ?? 0 }} mm</span>
                                    </td>
                                    <td>
                                        @php
                                            $risk = $prediction->predicted_flood_risk ?? 0;
                                            $color = $risk >= 80 ? 'danger' : ($risk >= 60 ? 'warning' : 'success');
                                            $text = $risk >= 80 ? 'Tinggi' : ($risk >= 60 ? 'Sedang' : 'Rendah');
                                        @endphp
                                        <span class="badge bg-{{ $color }} pulse-animation">
                                            {{ $risk }}% ({{ $text }})
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                <div class="progress-bar bg-success" style="width: {{ $prediction->confidence_score ?? 85 }}%"></div>
                                            </div>
                                            <span>{{ $prediction->confidence_score ?? 85 }}%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Selesai
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada prediksi yang dibuat</p>
                        <!-- PERBAIKAN 3: Ganti route dengan URL langsung -->
                        <a href="/predictions/knn" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Buat Prediksi Pertama
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- System Status -->
            <div class="col-lg-4 mb-4">
                <div class="glass-card p-4 h-100">
                    <h5 class="mb-3"><i class="fas fa-server me-2"></i> Status Sistem</h5>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <small>CPU Usage</small>
                            <small>65%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-info" style="width: 65%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Memory</small>
                            <small>78%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 78%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Storage</small>
                            <small>42%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 42%"></div>
                        </div>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Sistem berjalan normal. Terakhir diperbarui: {{ $stats['data_updated'] }}
                    </div>
                    <button class="btn btn-outline-primary w-100">
                        <i class="fas fa-sync-alt me-2"></i> Refresh Data
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-3">
        <div class="container text-center text-white">
            <p class="mb-0">
                &copy; {{ date('Y') }} SkyCast Intelligence - Sistem Prediksi Curah Hujan Berbasis AI
                <span class="mx-2">•</span>
                <span class="text-light">v2.0.0</span>
            </p>
            <small class="text-light opacity-75">Dashboard diperbarui setiap 30 detik</small>
        </div>
    </footer>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.35.0/dist/apexcharts.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.21/lodash.min.js"></script>

    <script>
        // Live Clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { 
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('live-clock').textContent = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Monthly Rainfall Chart
        const monthlyData = @json($monthlyData);
        const months = monthlyData.map(item => item.month);
        const rainfall = monthlyData.map(item => item.rainfall);
        
        const monthlyChart = new ApexCharts(document.querySelector("#monthlyChart"), {
            series: [{
                name: 'Curah Hujan',
                data: rainfall
            }],
            chart: {
                type: 'bar',
                height: '100%',
                toolbar: { show: true },
                animations: { enabled: true, speed: 800 }
            },
            colors: ['#4F46E5'],
            plotOptions: {
                bar: {
                    borderRadius: 10,
                    columnWidth: '60%',
                    dataLabels: { position: 'top' }
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function(val) { return val.toFixed(1) + 'mm'; },
                offsetY: -20,
                style: { fontSize: '12px', colors: ["#1F2937"] }
            },
            xaxis: { categories: months },
            yaxis: {
                title: { text: 'Curah Hujan (mm)' },
                labels: { formatter: function(val) { return val.toFixed(0); } }
            },
            grid: { borderColor: '#e7e7e7' },
            tooltip: {
                y: { 
                    formatter: function(val) { return val.toFixed(2) + ' mm'; },
                    title: { formatter: () => 'Curah Hujan:' }
                }
            },
            responsive: [{
                breakpoint: 480,
                options: { chart: { height: 300 } }
            }]
        });
        
        monthlyChart.render();

        // Real-time data simulation
        function simulateRealTimeData() {
            // Update weather temperature randomly
            const tempElement = document.querySelector('.display-2');
            if (tempElement) {
                const currentTemp = parseFloat(tempElement.textContent);
                const newTemp = currentTemp + (Math.random() - 0.5);
                tempElement.textContent = newTemp.toFixed(1) + '°C';
            }
            
            // Update humidity
            const humidityElement = document.querySelector('.col-md-6 .row .col-6:first-child h4');
            if (humidityElement) {
                const currentHumidity = parseInt(humidityElement.textContent);
                const newHumidity = Math.max(60, Math.min(95, currentHumidity + (Math.random() - 0.5) * 5));
                humidityElement.textContent = Math.round(newHumidity) + '%';
            }
        }
        
        // Simulate data every 30 seconds
        setInterval(simulateRealTimeData, 30000);

        // Add animation to stats cards on scroll
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__pulse');
                }
            });
        }, observerOptions);

        // Observe all glass cards
        document.querySelectorAll('.glass-card').forEach(card => {
            observer.observe(card);
        });

        // Auto-refresh dashboard every 2 minutes
        setInterval(() => {
            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    console.log('Dashboard refreshed at ' + new Date().toLocaleTimeString());
                });
        }, 120000);
    </script>
</body>
</html>
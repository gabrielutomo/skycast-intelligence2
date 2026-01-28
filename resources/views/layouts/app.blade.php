<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyCast Intelligence - Prediksi Curah Hujan Bandar Lampung</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
            --accent-blue: #60a5fa;
            --gradient-bg: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        
        .navbar-skycast {
            background: var(--gradient-bg) !important;
            box-shadow: 0 4px 20px rgba(30, 64, 175, 0.2);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(90deg, #ffffff 0%, #dbeafe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .weather-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            border: none;
        }
        
        .weather-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .weather-icon {
            font-size: 4rem;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .rain-animation {
            position: relative;
            overflow: hidden;
        }
        
        .rain-animation::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom,
                transparent 30%,
                rgba(59, 130, 246, 0.1) 50%,
                transparent 70%
            );
            animation: rain 2s linear infinite;
        }
        
        @keyframes rain {
            0% { transform: translateY(-100%) translateX(0); }
            100% { transform: translateY(100%) translateX(100px); }
        }
        
        .clock-wib {
            font-family: 'Courier New', monospace;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(90deg, #1e40af, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .btn-skycast {
            background: var(--gradient-bg);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
        
        .btn-skycast:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
            color: white;
        }
        
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            height: 500px;
        }
        
        #map {
            height: 100%;
            width: 100%;
        }
        
        .footer-skycast {
            background: var(--gradient-bg);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        .prediction-result {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            animation: fadeIn 1s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .loading-spinner {
            display: inline-block;
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            font-weight: 600;
        }
        
        .nav-link {
            padding: 8px 16px;
            margin: 0 2px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-skycast">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-cloud-sun-rain me-2"></i>SkyCast Intelligence
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') || request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('predictions.*') ? 'active' : '' }}" 
                           href="{{ route('predictions.index') }}">
                            <i class="fas fa-chart-line me-1"></i> Prediksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('predictions.knn.*') ? 'active' : '' }}" 
                           href="{{ route('predictions.knn.index') }}">
                            <i class="fas fa-calculator me-1"></i> Prediksi KNN
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('map.*') ? 'active' : '' }}" 
                           href="{{ route('map.index') }}">
                            <i class="fas fa-map me-1"></i> Peta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('data.*') ? 'active' : '' }}" 
                           href="{{ route('data.import') }}">
                            <i class="fas fa-database me-1"></i> Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}" 
                           href="{{ route('locations.index') }}">
                            <i class="fas fa-location-dot me-1"></i> Lokasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('weather.*') ? 'active' : '' }}" 
                           href="{{ route('weather.current') }}">
                            <i class="fas fa-cloud me-1"></i> Cuaca
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" 
                           href="{{ route('reports.rainfall') }}">
                            <i class="fas fa-file-alt me-1"></i> Laporan
                        </a>
                    </li>
                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('settings.profile') }}"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-1"></i> Register
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <!-- Breadcrumb -->
            @section('breadcrumb')
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                    @yield('breadcrumb_items')
                </ol>
            </nav>
            @show
            
            <!-- Page Title -->
            @hasSection('page_title')
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="display-6 fw-bold text-primary">
                        <i class="fas @yield('page_icon', 'fa-info-circle') me-2"></i>
                        @yield('page_title')
                    </h1>
                    @hasSection('page_subtitle')
                    <p class="text-muted">@yield('page_subtitle')</p>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- Main Content -->
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-skycast">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-cloud-sun-rain me-2"></i>SkyCast Intelligence</h5>
                    <p class="mt-3">Sistem Prediksi Curah Hujan Bandar Lampung berbasis KNN dan data BMKG.</p>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <p class="mt-3">
                        <i class="fas fa-user me-2"></i> Gabriel Adetya Utomo<br>
                        <i class="fas fa-envelope me-2"></i> gabriel.2211010059@mail.darmajaya.ac.id
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Navigasi Cepat</h5>
                    <ul class="list-unstyled mt-3">
                        <li><a href="{{ route('predictions.knn.index') }}" class="text-white text-decoration-none"><i class="fas fa-calculator me-2"></i> Prediksi KNN</a></li>
                        <li><a href="{{ route('map.index') }}" class="text-white text-decoration-none"><i class="fas fa-map me-2"></i> Peta Interaktif</a></li>
                        <li><a href="{{ route('data.historical.index') }}" class="text-white text-decoration-none"><i class="fas fa-database me-2"></i> Data Historis</a></li>
                        <li><a href="{{ route('reports.rainfall') }}" class="text-white text-decoration-none"><i class="fas fa-chart-bar me-2"></i> Laporan</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white my-4">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} SkyCast Intelligence. All rights reserved. 
                        <span class="ms-3" id="live-clock"></span>
                        <span class="ms-3">Versi 1.0.0</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.4.0/axios.min.js"></script>
    
    <script>
        // Live Clock WIB
        function updateClock() {
            const now = new Date();
            const options = { 
                timeZone: 'Asia/Jakarta',
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const dateString = now.toLocaleDateString('id-ID', options);
            const timeString = now.toLocaleTimeString('id-ID', { 
                timeZone: 'Asia/Jakarta',
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            
            document.getElementById('live-clock').innerHTML = 
                `<i class="fas fa-calendar-alt me-1"></i>${dateString} | <i class="fas fa-clock ms-2 me-1"></i>${timeString} WIB`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });

        // Active menu highlighting
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
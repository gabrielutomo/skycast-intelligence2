<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkyCast Intelligence - Peta Interaktif')</title>
    
    <!-- Meta Tags -->
    <meta name="description" content="Sistem Prediksi Curah Hujan Berbasis AI • Real-time Monitoring">
    <meta name="keywords" content="cuaca, prediksi, curah hujan, Bandar Lampung, peta, AI">
    <meta name="author" content="SkyCast Intelligence">
    
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/1.4.2/Control.FullScreen.css" />
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #1a73e8;
            --secondary: #34a853;
            --accent: #fbbc05;
            --danger: #ea4335;
            --dark: #202124;
            --gray: #5f6368;
            --light-gray: #f8f9fa;
            --white: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--dark);
        }
        
        .main-content {
            padding-top: 80px;
            min-height: calc(100vh - 120px);
        }
        
        /* Navigation */
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #4285f4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .time-display {
            text-align: right;
        }
        
        .time {
            font-family: 'Roboto Mono', monospace;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--dark);
            margin-bottom: 2px;
        }
        
        .date {
            font-size: 0.85rem;
            color: var(--gray);
        }
        
        /* Footer */
        .footer {
            background: white;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px 0;
            margin-top: auto;
        }
        
        /* Custom buttons */
        .btn-custom {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary-custom {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary-custom:hover {
            background: #0d62d9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 115, 232, 0.3);
            color: white;
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline-custom:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Card styles */
        .card-custom {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }
        
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        /* Map styles */
        .map-container {
            height: 600px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: 3px solid white;
            position: relative;
        }
        
        /* Risk indicators */
        .risk-high { color: var(--danger); }
        .risk-medium { color: var(--accent); }
        .risk-low { color: var(--secondary); }
        
        .risk-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-block;
        }
        
        .risk-badge-high { background: rgba(234, 67, 53, 0.1); color: var(--danger); }
        .risk-badge-medium { background: rgba(251, 188, 5, 0.1); color: var(--accent); }
        .risk-badge-low { background: rgba(52, 168, 83, 0.1); color: var(--secondary); }
        
        /* Notification */
        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 16px 24px;
            background: var(--secondary);
            color: white;
            border-radius: 12px;
            z-index: 9999;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease;
            display: none;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .map-container {
                height: 400px;
            }
            
            .main-content {
                padding-top: 60px;
            }
            
            .time-display {
                display: none;
            }
            
            /* Fix profile dropdown behavior in mobile */
            .navbar-collapse .dropdown-menu-end {
                left: 0 !important;
                right: auto !important;
            }
            
            .navbar-nav .dropdown-menu {
                border: none;
                background: var(--light-gray);
                margin-top: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
                <i class="fas fa-cloud-sun text-primary me-2"></i>
                <span>SkyCast Intelligence</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('map.index') }}">
                            <i class="fas fa-map-marked-alt me-1"></i> Peta Interaktif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('predictions.knn.index') }}">
                            <i class="fas fa-calculator me-1"></i> Buat Prediksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('data.historical.index') }}">
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <!-- Time Display -->
                    <div class="time-display me-3 d-none d-md-block">
                        <div class="time" id="currentTime">{{ $currentTime ?? '00:00:00' }}</div>
                        <div class="date" id="currentDate">{{ $currentDate ?? 'Minggu, 1 Januari 2023' }}</div>
                    </div>
                    
                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                            <div class="avatar me-2">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'User' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">{{ Auth::user()->name ?? 'User' }}</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('settings.profile') }}"><i class="fas fa-user-circle me-2"></i> Profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('settings.notifications') }}"><i class="fas fa-bell me-2"></i> Notifikasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('settings.system') }}"><i class="fas fa-cog me-2"></i> Pengaturan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">
                        <i class="fas fa-shield-alt me-1"></i> SkyCast Intelligence Dashboard v3.0
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="text-muted">
                        <i class="fas fa-database me-1"></i> Data sumber: BMKG 2025 • 
                        <i class="fas fa-map-marker-alt me-1"></i> Bandar Lampung, Indonesia
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/1.4.2/Control.FullScreen.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Update waktu real-time
        function updateDateTime() {
            const now = new Date();
            const time = now.toLocaleTimeString('id-ID', { 
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const date = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            const timeElement = document.getElementById('currentTime');
            const dateElement = document.getElementById('currentDate');
            
            if (timeElement) timeElement.textContent = time;
            if (dateElement) dateElement.textContent = date;
        }
        
        // Update waktu setiap detik
        setInterval(updateDateTime, 1000);
        updateDateTime(); // Initialize
        
        // Logout confirmation
        document.getElementById('logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin keluar?')) {
                e.preventDefault();
            }
        });
        
        // Show notification function
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.style.background = type === 'success' ? '#34a853' : 
                                           type === 'warning' ? '#fbbc05' : 
                                           type === 'error' ? '#ea4335' : '#1a73e8';
            
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 
                                   type === 'warning' ? 'exclamation-triangle' : 
                                   'info-circle'} me-2"></i>
                ${message}
            `;
            
            document.body.appendChild(notification);
            notification.style.display = 'block';
            
            // Auto hide
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }
        
        // Global notification function
        window.showNotification = showNotification;
    </script>
    
    @stack('scripts')
</body>
</html>
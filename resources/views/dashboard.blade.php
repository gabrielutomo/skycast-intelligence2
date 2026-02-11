<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyCast Intelligence Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Tambahkan library untuk PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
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
        
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Top Navigation Bar */
        .top-navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .profile-info {
            text-align: right;
        }
        
        .profile-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 1rem;
        }
        
        .profile-role {
            font-size: 0.85rem;
            color: var(--gray);
        }
        
        .profile-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #4285f4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .logout-btn {
            padding: 8px 20px;
            background: transparent;
            border: 2px solid var(--danger);
            border-radius: 10px;
            color: var(--danger);
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .logout-btn:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(234, 67, 53, 0.2);
        }
        
        /* Header Modern */
        .dashboard-header {
            background: var(--white);
            border-radius: 24px;
            padding: 24px 32px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .brand-section {
            flex: 1;
        }
        
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }
        
        .brand-logo i {
            font-size: 2rem;
            color: var(--primary);
            background: linear-gradient(135deg, var(--primary), #4285f4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .brand-logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
            letter-spacing: -0.5px;
        }
        
        .location-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: rgba(26, 115, 232, 0.1);
            border-radius: 20px;
            font-size: 0.9rem;
            color: var(--primary);
            margin-top: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .location-badge:hover {
            background: rgba(26, 115, 232, 0.2);
            border-color: rgba(26, 115, 232, 0.3);
            transform: translateY(-2px);
        }
        
        .location-badge i {
            font-size: 0.8rem;
        }
        
        .location-badge .location-indicator {
            margin-left: 5px;
            padding: 2px 6px;
            background: rgba(52, 168, 83, 0.1);
            border-radius: 10px;
            font-size: 0.7rem;
            color: var(--secondary);
        }
        
        .time-section {
            text-align: right;
            padding-left: 30px;
            border-left: 2px solid var(--light-gray);
        }
        
        .time-display {
            font-size: 2.5rem;
            font-weight: 300;
            font-family: 'Roboto Mono', monospace;
            color: var(--dark);
            line-height: 1;
            margin-bottom: 4px;
        }
        
        .date-display {
            font-size: 1rem;
            color: var(--gray);
            font-weight: 500;
        }
        
        .location-controls {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            justify-content: flex-end;
        }
        
        .location-btn {
            padding: 6px 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }
        
        .location-btn:hover {
            background: #0d62d9;
            transform: translateY(-2px);
        }
        
        /* Main Action Buttons */
        .action-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .action-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 15px 35px rgba(26, 115, 232, 0.15);
        }
        
        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), #4285f4);
        }
        
        .action-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            flex-shrink: 0;
        }
        
        .prediction-icon {
            background: linear-gradient(135deg, rgba(26, 115, 232, 0.1), rgba(66, 133, 244, 0.2));
            color: var(--primary);
        }
        
        .maps-icon {
            background: linear-gradient(135deg, rgba(52, 168, 83, 0.1), rgba(66, 133, 244, 0.2));
            color: var(--secondary);
        }
        
        .action-content h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .action-content p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        /* Weather Metrics Grid */
        .weather-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .metric-card {
            background: var(--white);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.03);
            position: relative;
        }
        
        .metric-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
        
        .metric-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }
        
        .metric-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        
        .temp-icon { background: rgba(234, 67, 53, 0.1); color: var(--danger); }
        .humidity-icon { background: rgba(66, 133, 244, 0.1); color: var(--primary); }
        .wind-icon { background: rgba(52, 168, 83, 0.1); color: var(--secondary); }
        .rain-icon { background: rgba(26, 115, 232, 0.1); color: var(--primary); }
        .uv-icon { background: rgba(251, 188, 5, 0.1); color: var(--accent); }
        
        .metric-header h4 {
            font-size: 1rem;
            color: var(--gray);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .location-indicator {
            margin-left: auto;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(52, 168, 83, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            font-size: 0.7rem;
            cursor: help;
        }
        
        .metric-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1;
            margin-bottom: 5px;
        }
        
        .metric-unit {
            font-size: 1rem;
            color: var(--gray);
            font-weight: 500;
        }
        
        .metric-detail {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 8px;
        }
        
        /* Main Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Chart Container */
        .chart-container {
            background: var(--white);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .chart-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .chart-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-solid {
            background: var(--primary);
            color: white;
            border: 2px solid var(--primary);
        }
        
        .btn-solid:hover {
            background: #0d62d9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 115, 232, 0.3);
        }
        
        /* Risk Areas */
        .risk-container {
            background: var(--white);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .risk-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .risk-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .risk-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .risk-item {
            background: var(--light-gray);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .risk-item:hover {
            border-color: var(--primary);
            background: white;
            transform: translateX(5px);
        }
        
        .risk-info h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .rainfall-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font-weight: 500;
        }
        
        .risk-badge {
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .risk-high { background: rgba(234, 67, 53, 0.1); color: var(--danger); }
        .risk-medium { background: rgba(251, 188, 5, 0.1); color: var(--accent); }
        .risk-low { background: rgba(52, 168, 83, 0.1); color: var(--secondary); }
        
        /* Footer */
        .dashboard-footer {
            text-align: center;
            padding: 25px;
            color: var(--gray);
            font-size: 0.9rem;
            background: var(--white);
            border-radius: 20px;
            margin-top: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }
        
        .footer-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .footer-link:hover {
            color: #0d62d9;
            text-decoration: underline;
        }
        
        /* Floating Action Button */
        .fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #4285f4);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 25px rgba(26, 115, 232, 0.3);
            z-index: 1000;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }
        
        .fab:hover {
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 12px 30px rgba(26, 115, 232, 0.4);
        }
        
        /* Media Queries for Responsiveness */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 12px;
            }

            .top-navbar {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .user-profile {
                width: 100%;
                justify-content: space-between;
            }

            .dashboard-header {
                flex-direction: column;
                padding: 20px;
                text-align: center;
                gap: 20px;
            }

            .brand-logo {
                justify-content: center;
            }

            .time-section {
                border-left: none;
                border-top: 2px solid var(--light-gray);
                padding-left: 0;
                padding-top: 20px;
                width: 100%;
                text-align: center;
            }

            .time-display {
                font-size: 2.2rem;
            }

            .action-grid {
                grid-template-columns: 1fr;
            }

            .action-card {
                padding: 20px;
            }

            .action-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .chart-header, .risk-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .chart-actions {
                width: 100%;
                justify-content: space-between;
            }

            .btn {
                padding: 8px 15px;
                font-size: 0.85rem;
            }

            .metric-card {
                padding: 18px;
            }

            .metric-value {
                font-size: 1.8rem;
            }

            .risk-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            
            .risk-badge {
                width: 100%;
                text-align: center;
            }

            .modal-content {
                width: 95% !important;
                padding: 20px !important;
            }
        }

        @media (max-width: 480px) {
            .brand-logo h1 {
                font-size: 1.5rem;
            }

            .time-display {
                font-size: 1.8rem;
            }

            .metric-card {
                padding: 15px;
            }

            .metric-header h4 {
                font-size: 0.8rem;
            }

            .action-content h3 {
                font-size: 1.2rem;
            }

            .fab {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
            }

            .location-badge {
                font-size: 0.8rem;
                padding: 6px 12px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        /* Glass Effect for Time */
        .time-section {
            position: relative;
        }
        
        .time-section::after {
            content: '';
            position: absolute;
            top: 50%;
            left: -15px;
            transform: translateY(-50%);
            width: 3px;
            height: 70%;
            background: linear-gradient(to bottom, transparent, var(--primary), transparent);
        }
        
        /* User Dropdown */
        .user-menu {
            position: relative;
            display: inline-block;
        }
        
        .user-menu-content {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background-color: white;
            min-width: 220px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            z-index: 1000;
            padding: 10px 0;
            margin-top: 10px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }
        
        .user-menu:hover .user-menu-content {
            display: block;
        }
        
        .user-menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .user-menu-item:hover {
            background: var(--light-gray);
            color: var(--primary);
        }
        
        .user-menu-divider {
            height: 1px;
            background: rgba(0, 0, 0, 0.1);
            margin: 8px 0;
        }
        
        /* Loading animation for download buttons */
        .download-loading {
            position: relative;
            pointer-events: none;
        }
        
        .download-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease-out;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideIn {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Loading animation */
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        /* Location info */
        .location-info {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Weather description */
        .weather-description {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <!-- Top Navigation Bar dengan Profil User -->
    <div class="dashboard-container">
        <div class="top-navbar animate-in">
            <div></div> <!-- Spacer untuk alignment -->
            
            <div class="user-profile">
                <div class="profile-info">
                    <div class="profile-name" id="userName">{{ Auth::user()->name ?? 'Administrator' }}</div>
                </div>
                
                <div class="user-menu">
                    <div class="profile-avatar" id="userAvatar">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                    
                    <div class="user-menu-content">
                        <div class="user-menu-item">
                            <i class="fas fa-user-circle"></i>
                            <span>Profil Saya</span>
                        </div>
                        <div class="user-menu-item">
                            <i class="fas fa-cog"></i>
                            <span>Pengaturan</span>
                        </div>
                        <div class="user-menu-item">
                            <i class="fas fa-history"></i>
                            <span>Aktivitas</span>
                        </div>
                        <div class="user-menu-divider"></div>
                        <a href="{{ route('logout') }}" class="user-menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: var(--danger);">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Keluar</span>
                        </a>
                        <!-- Form Logout Hidden -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
                
                <button class="logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </div>
        </div>
        
        <!-- Modern Header -->
        <header class="dashboard-header animate-in">
            <div class="brand-section">
                <div class="brand-logo">
                    <i class="fas fa-cloud-sun"></i>
                    <h1>SkyCast Intelligence</h1>
                </div>
                <p style="color: var(--gray); margin-bottom: 10px; font-size: 0.95rem;">
                    Sistem Prediksi Curah Hujan Di Bandar Lampung
                </p>
                <div class="location-badge" id="locationBadge" onclick="showLocationModal()">
                    <i class="fas fa-map-marker-alt"></i>
                    @if(isset($userLocation['is_detected']) && $userLocation['is_detected'] && $userArea != 'Bandar Lampung')
                        <span id="locationText">{{ $userArea }}, Bandar Lampung</span>
                        <span class="location-indicator" title="Data cuaca disesuaikan dengan lokasi Anda">
                            <i class="fas fa-user-check"></i>
                        </span>
                    @else
                        <span id="locationText">Bandar Lampung, Indonesia</span>
                        <span style="margin-left: 5px; font-size: 0.8em; opacity: 0.8;">
                            (klik untuk ubah lokasi)
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="time-section">
                <div class="location-controls">
                    <button class="location-btn" onclick="getUserLocation()">
                        <i class="fas fa-location-crosshairs"></i>
                        Deteksi Lokasi
                    </button>
                    <button class="location-btn" onclick="showLocationModal()">
                        <i class="fas fa-map-marker-alt"></i>
                        Pilih Lokasi
                    </button>
                </div>
                <div class="time-display" id="currentTime">02:13:51</div>
                <div class="date-display" id="currentDate">Selasa, 3 Februari 2026</div>
            </div>
        </header>
        
        <!-- Main Action Grid -->
        <div class="action-grid animate-in" style="animation-delay: 0.1s">
            <!-- Buat Prediksi Button -->
            <a href="{{ route('predictions.knn.index') }}" class="action-card">
                <div class="action-icon prediction-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <div class="action-content">
                    <h3>Buat Prediksi KNN</h3>
                    <p>Analisis data cuaca dengan algoritma K-Nearest Neighbors untuk prediksi akurat</p>
                </div>
                <i class="fas fa-arrow-right" style="position: absolute; right: 30px; color: var(--primary);"></i>
            </a>
            
            <!-- Lihat Peta Button -->
            <a href="{{ route('map.index') }}" class="action-card">
                <div class="action-icon maps-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="action-content">
                    <h3>Lihat Peta Interaktif</h3>
                    <p>Visualisasi data curah hujan dalam peta real-time</p>
                </div>
                <i class="fas fa-arrow-right" style="position: absolute; right: 30px; color: var(--secondary);"></i>
            </a>
        </div>
        
        <!-- Weather Metrics -->
        <div class="weather-grid">
            <!-- Temperature Card -->
            <div class="metric-card animate-in" style="animation-delay: 0.2s">
                <div class="metric-header">
                    <div class="metric-icon temp-icon">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <h4>Suhu</h4>
                    @if(isset($currentWeather['is_user_location']) && $currentWeather['is_user_location'])
                        <div class="location-indicator" title="Data berdasarkan lokasi Anda">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>
                <div class="metric-value">
                    {{ number_format($currentWeather['temperature'] ?? 28, 1) }}<span class="metric-unit">°C</span>
                </div>
                <div class="metric-detail">
                    Terasa: {{ $currentWeather['feels_like'] ?? 30 }}°C
                </div>
                @if(isset($currentWeather['is_user_location']) && $currentWeather['is_user_location'])
                    <div class="location-info">
                        <i class="fas fa-map-pin"></i>
                        {{ $userArea }}
                    </div>
                @endif
            </div>
            
            <!-- Humidity Card -->
            <div class="metric-card animate-in" style="animation-delay: 0.3s">
                <div class="metric-header">
                    <div class="metric-icon humidity-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h4>Kelembaban</h4>
                </div>
                <div class="metric-value">
                    {{ number_format($currentWeather['humidity'] ?? 75, 1) }}<span class="metric-unit">%</span>
                </div>
                <div class="weather-description">
                    <i class="fas fa-cloud"></i>
                    {{ $currentWeather['description'] ?? 'Cerah Berawan' }}
                </div>
            </div>
            
            <!-- Wind Speed Card -->
            <div class="metric-card animate-in" style="animation-delay: 0.4s">
                <div class="metric-header">
                    <div class="metric-icon wind-icon">
                        <i class="fas fa-wind"></i>
                    </div>
                    <h4>Kecepatan Angin</h4>
                </div>
                <div class="metric-value">
                    {{ number_format($currentWeather['wind_speed'] ?? 6, 1) }}<span class="metric-unit">km/h</span>
                </div>
                <div class="metric-detail">
                    Arah: {{ $currentWeather['wind_direction'] ?? 'E' }}
                </div>
            </div>
            
            <!-- Rainfall Card -->
            <div class="metric-card animate-in" style="animation-delay: 0.5s">
                <div class="metric-header">
                    <div class="metric-icon rain-icon">
                        <i class="fas fa-cloud-rain"></i>
                    </div>
                    <h4>Curah Hujan</h4>
                </div>
                <div class="metric-value">
                    {{ number_format($currentWeather['precipitation'] ?? 3.9, 1) }}<span class="metric-unit">mm</span>
                </div>
                <div class="metric-detail">
                    Intensitas: {{ $currentWeather['rain_intensity'] ?? 'Ringan' }}
                </div>
            </div>
            
            <!-- UV Index Card -->
            <div class="metric-card animate-in" style="animation-delay: 0.6s">
                <div class="metric-header">
                    <div class="metric-icon uv-icon">
                        <i class="fas fa-sun"></i>
                    </div>
                    <h4>UV Index</h4>
                </div>
                <div class="metric-value">
                    {{ $currentWeather['uv_index'] ?? 11 }}<span class="metric-unit"></span>
                </div>
                <div class="metric-detail">
                    Visibilitas: {{ $currentWeather['visibility'] ?? 10 }} km
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="content-grid">
            <!-- Chart Section -->
            <div class="chart-container animate-in" style="animation-delay: 0.7s">
                <div class="chart-header">
                    <h2 class="chart-title">Curah Hujan Bulanan (mm)</h2>
                    <div class="chart-actions">
                        <button class="btn btn-outline" id="pdfDownloadBtn" onclick="downloadChartPDF()">
                            <i class="fas fa-file-pdf"></i> PDF
                        </button>
                        <button class="btn btn-solid" id="excelDownloadBtn" onclick="downloadChartExcel()">
                            <i class="fas fa-file-excel"></i> Excel
                        </button>
                    </div>
                </div>
                <canvas id="rainfallChart"></canvas>
                <div style="margin-top: 20px; text-align: center;">
                    <a href="{{ route('predictions.knn.index') }}" class="btn btn-solid" style="width: 100%;">
                        <i class="fas fa-calculator"></i> Buat Prediksi dengan Data Ini
                    </a>
                </div>
            </div>
            
            <!-- Risk Areas -->
            <div class="risk-container animate-in" style="animation-delay: 0.8s">
                <div class="risk-header">
                    <h2 class="risk-title">Area Risiko Tinggi</h2>
                    <button class="btn btn-outline" onclick="refreshRiskAreas()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
                <div class="risk-list" id="riskAreasList">
                    @foreach($highRiskAreas as $area)
                        <div class="risk-item">
                            <div class="risk-info">
                                <h4>{{ $area['name'] }}</h4>
                                <div class="rainfall-indicator">
                                    <i class="fas fa-cloud-rain"></i>
                                    <span>{{ $area['rainfall'] }} mm curah hujan</span>
                                </div>
                            </div>
                            <div class="risk-badge risk-{{ $area['alert'] ?? 'low' }}">
                                {{ $area['risk'] }}% Risiko
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="dashboard-footer animate-in" style="animation-delay: 1.0s">
            <p>SkyCast Intelligence Dashboard • Sistem Prediksi Curah Hujan Bandar Lampung</p>
            <p style="margin-top: 8px; font-size: 0.85rem; color: var(--gray);">
                <i class="fas fa-shield-alt"></i> Menggunakan algoritma KNN • 
                <i class="fas fa-database"></i> Sumber Data: BMKG Maritim Lampung (Panjang)
            </p>
            <div class="footer-links">
                <a href="{{ route('predictions.knn.index') }}" class="footer-link">Buat Prediksi</a>
                <a href="{{ route('map.index') }}" class="footer-link">Lihat Peta</a>
                <a href="{{ route('about') }}" class="footer-link">Tentang</a>
            </div>
        </footer>
    </div>
    
    <!-- Floating Action Button -->
    <a href="{{ route('predictions.knn.index') }}" class="fab">
        <i class="fas fa-plus"></i>
    </a>

    <script>
        // Data dari PHP
        const currentWeather = @json($currentWeather);
        const userLocation = @json($userLocation);
        const userArea = @json($userArea);
        const monthlyData = @json($monthlyData);
        const highRiskAreas = @json($highRiskAreas);
        
        // Tahun untuk label (server-side)
        let lastYear = @json($lastYear ?? null);
        let nextYear = @json($nextYear ?? null);
        if (lastYear === null) lastYear = (new Date()).getFullYear() - 1;
        if (nextYear === null) nextYear = lastYear + 1;

        // Data Curah Hujan untuk Chart (gunakan total_rainfall dan prediksi server)
        const monthlyRainfall = {
            labels: monthlyData.map(item => item.month),
            actual: monthlyData.map(item => item.total_rainfall || item.rainfall || 0),
            predicted: @json($predictedMonthly ?? array_fill(0,12,0))
        };

        // Fungsi untuk mendapatkan lokasi pengguna
        function getUserLocation() {
            showNotification('Mendeteksi lokasi Anda...', 'info');
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const latitude = position.coords.latitude;
                        const longitude = position.coords.longitude;
                        const accuracy = position.coords.accuracy;
                        
                        // Kirim lokasi ke server
                        updateUserLocation(latitude, longitude, accuracy);
                    },
                    function(error) {
                        console.log('Error getting location:', error);
                        showNotification('Tidak dapat mengakses lokasi. Menggunakan lokasi default.', 'warning');
                        // Fallback to manual selection
                        showLocationModal();
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                showNotification('Browser tidak mendukung geolocation', 'warning');
                showLocationModal();
            }
        }
        
        // Update lokasi ke server via AJAX (tanpa reload halaman)
        function updateUserLocation(latitude, longitude, accuracy) {
            showNotification('Mengupdate lokasi...', 'info');
            
            fetch('{{ route("dashboard.updateLocation") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    latitude: latitude,
                    longitude: longitude,
                    accuracy: accuracy || 100,
                    no_redirect: true
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Lokasi terdeteksi: ' + data.area, 'success');
                    updateLocationDisplay(data.area, latitude, longitude);
                    
                    // Reload halaman dengan koordinat baru agar data cuaca diperbarui
                    setTimeout(() => {
                        window.location.href = '{{ route("dashboard") }}?selected_lat=' + latitude + '&selected_lng=' + longitude + '&selected_area=' + encodeURIComponent(data.area);
                    }, 1000);
                } else {
                    showNotification('Gagal mengupdate lokasi', 'error');
                }
            })
            .catch(error => {
                console.error('Error updating location:', error);
                // Fallback: redirect langsung dengan GET params
                window.location.href = '{{ route("dashboard") }}?selected_lat=' + latitude + '&selected_lng=' + longitude;
            });
        }
        
        // Update tampilan lokasi
        function updateLocationDisplay(area, lat, lng) {
            const locationBadge = document.getElementById('locationBadge');
            const locationText = document.getElementById('locationText');
            
            if (locationBadge && locationText) {
                locationText.textContent = `${area}, Bandar Lampung`;
                
                // Update badge dengan indikator
                locationBadge.innerHTML = `
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="locationText">${area}, Bandar Lampung</span>
                    <span class="location-indicator" title="Data cuaca disesuaikan dengan lokasi Anda">
                        <i class="fas fa-user-check"></i>
                    </span>
                    <span style="margin-left: 5px; font-size: 0.7em; opacity: 0.7;">
                        (${lat.toFixed(4)}, ${lng.toFixed(4)})
                    </span>
                `;
            }
        }
        
        // Refresh data cuaca berdasarkan lokasi
        function refreshWeatherData() {
            showNotification('Memperbarui data cuaca...', 'info');
            
            fetch('{{ route("dashboard.refreshData") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update data cuaca di UI
                    updateWeatherMetrics(data.data.currentWeather);
                    updateLocationDisplay(
                        data.data.userLocation.area,
                        data.data.userLocation.latitude,
                        data.data.userLocation.longitude
                    );
                    showNotification('Data cuaca berhasil diperbarui!', 'success');
                }
            })
            .catch(error => {
                console.error('Error refreshing weather data:', error);
                showNotification('Gagal memperbarui data cuaca', 'error');
            });
        }
        
        // Refresh dashboard stats
        function refreshDashboardStats() {
            const refreshBtn = event.target.closest('.btn');
            const originalHTML = refreshBtn.innerHTML;
            
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            refreshBtn.disabled = true;
            
            setTimeout(() => {
                refreshBtn.innerHTML = originalHTML;
                refreshBtn.disabled = false;
                showNotification('Statistik diperbarui!', 'success');
            }, 1000);
        }
        
        // Update metrics cuaca berdasarkan data dari server
        function updateWeatherMetrics(weatherData) {
            console.log('Updating weather metrics:', weatherData);
            
            // Update temperature
            const tempElement = document.querySelectorAll('.metric-value')[0];
            if (tempElement) {
                tempElement.innerHTML = `${weatherData.temperature}<span class="metric-unit">°C</span>`;
            }
            
            // Update temperature detail
            const tempDetail = document.querySelectorAll('.metric-detail')[0];
            if (tempDetail) {
                tempDetail.innerHTML = `Terasa: ${weatherData.feels_like}°C`;
            }
            
            // Update humidity
            const humidityElement = document.querySelectorAll('.metric-value')[1];
            if (humidityElement) {
                humidityElement.innerHTML = `${weatherData.humidity}<span class="metric-unit">%</span>`;
            }
            
            // Update weather description
            const weatherDesc = document.querySelectorAll('.weather-description')[0];
            if (weatherDesc) {
                weatherDesc.innerHTML = `<i class="fas fa-cloud"></i> ${weatherData.description}`;
            }
            
            // Update wind speed
            const windElement = document.querySelectorAll('.metric-value')[2];
            if (windElement) {
                windElement.innerHTML = `${weatherData.wind_speed}<span class="metric-unit">km/h</span>`;
            }
            
            // Update wind detail
            const windDetail = document.querySelectorAll('.metric-detail')[2];
            if (windDetail) {
                windDetail.innerHTML = `Arah: ${weatherData.wind_direction}`;
            }
            
            // Update rainfall
            const rainElement = document.querySelectorAll('.metric-value')[3];
            if (rainElement) {
                rainElement.innerHTML = `${weatherData.precipitation}<span class="metric-unit">mm</span>`;
            }
            
            // Update rainfall detail
            const rainDetail = document.querySelectorAll('.metric-detail')[3];
            if (rainDetail) {
                rainDetail.innerHTML = `Intensitas: ${weatherData.rain_intensity}`;
            }
            
            // Update UV index
            const uvElement = document.querySelectorAll('.metric-value')[4];
            if (uvElement) {
                uvElement.innerHTML = `${weatherData.uv_index}<span class="metric-unit"></span>`;
            }
            
            // Update visibility detail
            const uvDetail = document.querySelectorAll('.metric-detail')[4];
            if (uvDetail) {
                uvDetail.innerHTML = `Visibilitas: ${weatherData.visibility} km`;
            }
            
            // Update location indicators
            const locationIndicators = document.querySelectorAll('.location-indicator');
            locationIndicators.forEach(indicator => {
                if (weatherData.is_user_location) {
                    indicator.style.display = 'flex';
                } else {
                    indicator.style.display = 'none';
                }
            });
        }
        
        // Modal untuk pilih lokasi manual dengan 20 kecamatan
        function showLocationModal() {
            // Hapus modal sebelumnya jika ada
            const existingModal = document.querySelector('.modal-overlay');
            if (existingModal) {
                existingModal.remove();
            }
            
            const modal = document.createElement('div');
            modal.className = 'modal-overlay';
            
            modal.innerHTML = `
                <div class="modal-content">
                    <h3 style="margin-bottom: 20px; color: var(--dark);">Pilih Kecamatan di Bandar Lampung</h3>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: var(--gray); font-weight: 500;">Pilih Kecamatan</label>
                        <select id="locationSelect" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; margin-bottom: 15px;">
                            <option value="-5.42444,105.24222">Tanjung Karang Barat</option>
                            <option value="-5.41667,105.25833">Tanjung Karang Pusat</option>
                            <option value="-5.41028,105.27500">Tanjung Karang Timur</option>
                            <option value="-5.36275,105.2297">Rajabasa</option>
                            <option value="-5.45500,105.25111">Teluk Betung Barat</option>
                            <option value="-5.45000,105.266667">Teluk Betung Selatan</option>
                            <option value="-5.44500,105.28222">Teluk Betung Timur</option>
                            <option value="-5.44000,105.25556">Teluk Betung Utara</option>
                            <option value="-5.47791,105.28803">Panjang</option>
                            <option value="-5.43291,105.27265">Kedamaian</option>
                            <option value="-5.40273,105.28375">Sukabumi</option>
                            <option value="-5.43487,105.26758">Bumi Waras</option>
                            <option value="-5.39167,105.27500">Tanjung Senang</option>
                            <option value="-5.38722,105.21389">Kemiling</option>
                            <option value="-5.40631,105.25345">Sukarame</option>
                            <option value="-5.36139,105.24111">Langkapura</option>
                            <option value="-5.41417,105.26639">Enggal</option>
                            <option value="-5.39944,105.24444">Kedaton</option>
                            <option value="-5.36389,105.28056">Labuhan Ratu</option>
                            <option value="-5.38472,105.29028">Way Halim</option>
                        </select>
                        
                        <div style="font-size: 0.9rem; color: var(--gray); margin-bottom: 20px;">
                            <p>Data cuaca akan disesuaikan berdasarkan lokasi yang dipilih.</p>
                            <p><strong>Catatan:</strong> Halaman akan refresh untuk memuat data baru.</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button onclick="this.closest('.modal-overlay').remove()" 
                                style="padding: 10px 20px; background: #f1f5f9; border: none; border-radius: 10px; cursor: pointer; font-weight: 500;">
                            Batal
                        </button>
                        <button onclick="selectManualLocation()" 
                                style="padding: 10px 20px; background: var(--primary); color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 500;">
                            Pilih Lokasi & Refresh
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
        }
        
        function selectManualLocation() {
            const select = document.getElementById('locationSelect');
            const [latitude, longitude] = select.value.split(',').map(Number);
            
            updateUserLocation(latitude, longitude, 100);
        }

        // Fungsi logout dengan Laravel CSRF Token
        function logout() {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                showNotification('Sedang mengeluarkan Anda...', 'info');
                
                // Submit form logout dengan CSRF token
                document.getElementById('logout-form').submit();
            }
            return false;
        }

        // Inisialisasi waktu real-time
        function updateDateTime() {
            const now = new Date();
            
            // Format waktu
            const time = now.toLocaleTimeString('id-ID', { 
                hour12: false,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            
            // Format tanggal
            const date = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            document.getElementById('currentTime').textContent = time;
            document.getElementById('currentDate').textContent = date;
        }

        // Render chart curah hujan
        function renderRainfallChart() {
            const ctx = document.getElementById('rainfallChart').getContext('2d');
            
            // Hapus chart lama jika ada
            if (window.rainfallChartInstance) {
                window.rainfallChartInstance.destroy();
            }
            
            window.rainfallChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: monthlyRainfall.labels,
                    datasets: [
                        {
                            label: 'Data Aktual ' + lastYear,
                            data: monthlyRainfall.actual,
                            borderColor: '#1a73e8',
                            backgroundColor: 'rgba(26, 115, 232, 0.05)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#1a73e8',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 8
                        },
                        {
                            label: 'Prediksi KNN ' + nextYear,
                            data: monthlyRainfall.predicted,
                            borderColor: '#34a853',
                            backgroundColor: 'rgba(52, 168, 83, 0.05)',
                            borderWidth: 3,
                            borderDash: [5, 5],
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#34a853',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: '#202124',
                                font: {
                                    size: 14,
                                    family: "'Segoe UI', sans-serif"
                                },
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(32, 33, 36, 0.9)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#1a73e8',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            displayColors: true,
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.parsed.y} mm`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#5f6368',
                                font: {
                                    size: 12,
                                    family: "'Segoe UI', sans-serif"
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#5f6368',
                                font: {
                                    size: 12,
                                    family: "'Segoe UI', sans-serif"
                                },
                                callback: function(value) {
                                    return value + ' mm';
                                }
                            },
                            title: {
                                display: true,
                                text: 'Curah Hujan (mm)',
                                color: '#202124',
                                font: {
                                    size: 14,
                                    weight: 'bold',
                                    family: "'Segoe UI', sans-serif"
                                },
                                padding: {top: 10, bottom: 20}
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        }

        // Render area risiko
        function renderRiskAreas() {
            const container = document.getElementById('riskAreasList');
            if (!container) return;
            
            container.innerHTML = '';
            
            highRiskAreas.forEach(area => {
                let riskClass = 'risk-low';
                if (area.risk >= 70) riskClass = 'risk-high';
                else if (area.risk >= 60) riskClass = 'risk-medium';
                
                const areaElement = document.createElement('div');
                areaElement.className = 'risk-item';
                areaElement.innerHTML = `
                    <div class="risk-info">
                        <h4>${area.name}</h4>
                        <div class="rainfall-indicator">
                            <i class="fas fa-cloud-rain"></i>
                            <span>${area.rainfall} mm curah hujan</span>
                        </div>
                    </div>
                    <div class="risk-badge ${riskClass}">
                        ${area.risk}% Risiko
                    </div>
                `;
                container.appendChild(areaElement);
            });
        }

        // Fungsi download PDF
        function downloadChartPDF() {
            // Prefer server-side export so data is filtered by user location and consistent
            const pdfBtn = document.getElementById('pdfDownloadBtn');
            const baseUrl = '{{ route("export.rainfall.pdf") }}';
            const params = new URLSearchParams();
            if (userLocation && userLocation.latitude && userLocation.longitude) {
                params.set('user_lat', userLocation.latitude);
                params.set('user_lng', userLocation.longitude);
            }
            const url = baseUrl + '?' + params.toString();

            // Open in new tab to trigger browser download (server will return file)
            window.open(url, '_blank');
            showNotification('Permintaan PDF terkirim, periksa unduhan browser Anda.', 'info');
        }

        // Fungsi download Excel
        function downloadChartExcel() {
            // Use server-side Excel export so data is generated per user location
            const baseUrl = '{{ route("export.rainfall.excel") }}';
            const params = new URLSearchParams();
            if (userLocation && userLocation.latitude && userLocation.longitude) {
                params.set('user_lat', userLocation.latitude);
                params.set('user_lng', userLocation.longitude);
            }
            const url = baseUrl + '?' + params.toString();

            // Open export in new tab to trigger download
            window.open(url, '_blank');
            showNotification('Permintaan Excel terkirim, periksa unduhan browser Anda.', 'info');
        }

        // Refresh data area risiko
        function refreshRiskAreas() {
            const refreshBtn = event.target.closest('.btn');
            const originalHTML = refreshBtn.innerHTML;
            
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
            refreshBtn.disabled = true;
            
            setTimeout(() => {
                // Simulasi update data risiko
                showNotification('Data area risiko berhasil diperbarui!', 'success');
                refreshBtn.innerHTML = originalHTML;
                refreshBtn.disabled = false;
            }, 1000);
        }

        // Fungsi notifikasi
        function showNotification(message, type = 'success') {
            // Hapus notifikasi sebelumnya
            const existingNotifications = document.querySelectorAll('.notification');
            existingNotifications.forEach(notification => notification.remove());
            
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.style.cssText = `
                position: fixed;
                top: 30px;
                right: 30px;
                padding: 16px 24px;
                background: ${type === 'success' ? '#34a853' : type === 'error' ? '#ea4335' : '#1a73e8'};
                color: white;
                border-radius: 12px;
                z-index: 1000;
                box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                animation: slideIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 10px;
                max-width: 350px;
            `;
            
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
                ${message}
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s cubic-bezier(0.4, 0, 0.2, 1) forwards';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Animasi CSS untuk notifikasi
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Dashboard initialized with data:', { 
                currentWeather, 
                userLocation, 
                userArea,
                highRiskAreas 
            });
            
            // Update waktu
            updateDateTime();
            renderRainfallChart();
            renderRiskAreas();
            
            // Update waktu setiap detik
            setInterval(updateDateTime, 1000);
            
            // Update data cuaca setiap 5 menit
            setInterval(refreshWeatherData, 300000);
            
            // Coba dapatkan lokasi pengguna saat pertama kali load
            setTimeout(() => {
                if (!userLocation.is_detected) {
                    getUserLocation();
                }
            }, 2000);
            
            // Tambahkan animasi pada card saat scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });
            
            document.querySelectorAll('.metric-card, .action-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
            
            // Event listener untuk logout
            document.querySelector('.logout-btn').addEventListener('click', logout);
            
            // Event listener untuk dropdown menu
            const userMenu = document.querySelector('.user-menu');
            if (userMenu) {
                userMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
            
            // Close dropdown ketika klik di luar
            document.addEventListener('click', function() {
                const menuContent = document.querySelector('.user-menu-content');
                if (menuContent) {
                    menuContent.style.display = 'none';
                }
            });
            
            // Close modal ketika klik di luar
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('modal-overlay')) {
                    e.target.remove();
                }
            });
            
            // Tambahkan event listener untuk tombol refresh
            const refreshBtn = document.querySelector('.btn-outline');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', refreshDashboardStats);
            }
        });
    </script>
</body>
</html>
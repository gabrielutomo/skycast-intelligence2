<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyCast Intelligence - Prediksi Curah Hujan Bandar Lampung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .welcome-card {
            background: white;
            border-radius: 25px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 800px;
            width: 90%;
            animation: fadeIn 1s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .logo {
            font-size: 3.5rem;
            color: #3b82f6;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        .title {
            background: linear-gradient(90deg, #1e40af, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            font-size: 2.8rem;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #6b7280;
            font-size: 1.2rem;
            margin-bottom: 40px;
        }
        
        .features {
            margin: 30px 0;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            background: #f8fafc;
            transform: translateX(10px);
        }
        
        .feature-icon {
            background: #eff6ff;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: #3b82f6;
            font-size: 1.5rem;
        }
        
        .btn-skycast {
            background: linear-gradient(90deg, #1e40af, #3b82f6);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.4);
        }
        
        .btn-skycast:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
            color: white;
        }
        
        .footer-info {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="welcome-card">
        <div class="text-center">
            <div class="logo">
                <i class="fas fa-cloud-sun-rain"></i>
            </div>
            
            <h1 class="title">SkyCast Intelligence</h1>
            <p class="subtitle">Sistem Prediksi Curah Hujan Bandar Lampung Berbasis AI</p>
        </div>
        
        <div class="features">
            <h4 class="mb-4 text-center"><i class="fas fa-star me-2"></i>Fitur Utama</h4>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Algoritma KNN</h6>
                            <p class="mb-0 text-muted small">Prediksi akurat dengan machine learning</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Peta Interaktif</h6>
                            <p class="mb-0 text-muted small">Visualisasi data kecamatan Bandar Lampung</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Prediksi Real-time</h6>
                            <p class="mb-0 text-muted small">Analisis cuaca untuk hari-hari mendatang</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-file-excel"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Export Excel</h6>
                            <p class="mb-0 text-muted small">Download data prediksi untuk analisis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('login') }}" class="btn btn-skycast me-3">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                <i class="fas fa-user-plus me-2"></i> Register
            </a>
        </div>
        
        <div class="footer-info text-center">
            <p class="mb-2">
                <i class="fas fa-user me-1"></i> Gabriel Adetya Utomo | 
                <i class="fas fa-envelope me-1 ms-2"></i> gabriel.2211010059@mail.darmajaya.ac.id
            </p>
            <p class="mb-0">
                <i class="fas fa-bug me-1"></i> Laporkan bug melalui email di atas
            </p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
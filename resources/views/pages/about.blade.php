<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - SkyCast Intelligence</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        
        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Navigation */
        .navbar {
            background: var(--white);
            border-radius: 20px;
            padding: 15px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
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
        
        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .nav-link {
            color: var(--gray);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary);
            background: rgba(26, 115, 232, 0.1);
        }
        
        .nav-link.active {
            color: var(--primary);
            background: rgba(26, 115, 232, 0.1);
        }
        
        .back-btn {
            padding: 8px 20px;
            background: transparent;
            border: 2px solid var(--primary);
            border-radius: 10px;
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .back-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary), #4285f4);
            border-radius: 24px;
            padding: 60px 40px;
            margin-bottom: 40px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1%, transparent 1%);
            background-size: 20px 20px;
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-20px) rotate(360deg); }
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto 30px;
            position: relative;
            z-index: 1;
        }
        
        /* Content Sections */
        .content-section {
            background: var(--white);
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .section-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .section-title i {
            font-size: 2rem;
            color: var(--primary);
            background: linear-gradient(135deg, var(--primary), #4285f4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-title h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 2px solid rgba(255,255,255,0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--primary);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }
        
        .icon-blue { background: rgba(26, 115, 232, 0.1); color: var(--primary); }
        .icon-green { background: rgba(52, 168, 83, 0.1); color: var(--secondary); }
        .icon-red { background: rgba(234, 67, 53, 0.1); color: var(--danger); }
        .icon-yellow { background: rgba(251, 188, 5, 0.1); color: var(--accent); }
        
        .card-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            flex: 1;
        }
        
        .card-content {
            line-height: 1.8;
            color: var(--gray);
        }
        
        .card-content p {
            margin-bottom: 15px;
        }
        
        .card-content ul {
            list-style-type: none;
            margin: 15px 0;
        }
        
        .card-content li {
            padding: 8px 0;
            position: relative;
            padding-left: 25px;
        }
        
        .card-content li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--secondary);
            font-weight: bold;
        }
        
        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        
        .feature-item {
            text-align: center;
            padding: 25px;
            background: rgba(26, 115, 232, 0.05);
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            background: rgba(26, 115, 232, 0.1);
            transform: translateY(-5px);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--primary), #4285f4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }
        
        .feature-item h4 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--dark);
        }
        
        .feature-item p {
            color: var(--gray);
            line-height: 1.6;
        }
        
        /* Developer Info */
        .developer-card {
            background: linear-gradient(135deg, var(--primary), #4285f4);
            border-radius: 24px;
            padding: 40px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .developer-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        }
        
        .developer-avatar {
            width: 150px;
            height: 150px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1));
            border: 5px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
            position: relative;
            z-index: 1;
        }
        
        .developer-info h3 {
            font-size: 2rem;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }
        
        .developer-info p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .university-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 15px;
            position: relative;
            z-index: 1;
        }
        
        /* Footer */
        .about-footer {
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
        
        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 25px;
            background: var(--light-gray);
            border-radius: 15px;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-title {
                font-size: 2.2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .content-section {
                padding: 25px;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Rain Animation */
        .rain-animation {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 0;
        }
        
        .raindrop {
            position: absolute;
            background: linear-gradient(to bottom, rgba(255,255,255,0.3), transparent);
            width: 2px;
            height: 20px;
            border-radius: 10px;
            animation: rainFall linear infinite;
        }
        
        @keyframes rainFall {
            to {
                transform: translateY(100vh);
            }
        }
    </style>
</head>
<body>
    <div class="about-container">
        <!-- Navigation -->
        <nav class="navbar animate-in">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <i class="fas fa-cloud-sun"></i>
                <h1>SkyCast Intelligence</h1>
            </a>
            <div class="nav-links">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('predictions.knn.index') }}" class="nav-link">Prediksi</a>
                <a href="{{ route('map.index') }}" class="nav-link">Peta</a>
                <a href="{{ route('about') }}" class="nav-link active">Tentang</a>
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </nav>
        
        <!-- Hero Section -->
        <section class="hero-section animate-in" style="animation-delay: 0.1s">
            <div class="rain-animation" id="rainAnimation"></div>
            <h1 class="hero-title">SkyCast Intelligence</h1>
            <p class="hero-subtitle">
                Sistem Prediksi Curah Hujan Berbasis AI dengan Algoritma K-Nearest Neighbors (KNN) 
                untuk Monitoring dan Peringatan Dini Banjir di Bandar Lampung
            </p>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">20</div>
                    <div class="stat-label">Kecamatan</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">82%</div>
                    <div class="stat-label">Akurasi</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Monitoring</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">AI</div>
                    <div class="stat-label">Kecerdasan Buatan</div>
                </div>
            </div>
        </section>
        
        <!-- What is Rainfall Section -->
        <section class="content-section animate-in" style="animation-delay: 0.2s">
            <div class="section-title">
                <i class="fas fa-cloud-rain"></i>
                <h2>Apa itu Curah Hujan?</h2>
            </div>
            
            <div class="cards-grid">
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon icon-blue">
                            <i class="fas fa-tint"></i>
                        </div>
                        <h3>Definisi</h3>
                    </div>
                    <div class="card-content">
                        <p>
                            <strong>Curah hujan</strong> adalah jumlah air hujan yang jatuh pada suatu daerah 
                            dalam periode waktu tertentu. Diukur dalam satuan milimeter (mm), 
                            di mana 1 mm curah hujan setara dengan 1 liter air per meter persegi.
                        </p>
                        <p>
                            Curah hujan merupakan komponen utama dalam siklus hidrologi dan 
                            mempengaruhi berbagai aspek kehidupan, mulai dari pertanian, 
                            pasokan air, hingga risiko bencana alam.
                        </p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon icon-green">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Klasifikasi Intensitas</h3>
                    </div>
                    <div class="card-content">
                        <ul>
                            <li><strong>Hujan Ringan (0.5 - 20 mm/hari)</strong>: Tidak menimbulkan gangguan signifikan</li>
                            <li><strong>Hujan Sedang (20 - 50 mm/hari)</strong>: Dapat menyebabkan genangan air</li>
                            <li><strong>Hujan Lebat (50 - 100 mm/hari)</strong>: Berpotensi menyebabkan banjir</li>
                            <li><strong>Hujan Sangat Lebat (&gt;100 mm/hari)</strong>: Berisiko tinggi menyebabkan banjir bandang</li>
                            <li><strong>Ekstrem (&gt;150 mm/hari)</strong>: Berpotensi bencana besar</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Why Predict Rainfall Section -->
        <section class="content-section animate-in" style="animation-delay: 0.3s">
            <div class="section-title">
                <i class="fas fa-question-circle"></i>
                <h2>Mengapa Perlu Memprediksi Curah Hujan?</h2>
            </div>
            
            <div class="cards-grid">
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon icon-red">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h3>Peringatan Dini Banjir</h3>
                    </div>
                    <div class="card-content">
                        <p>
                            Prediksi curah hujan yang akurat memungkinkan sistem peringatan dini 
                            banjir bekerja lebih efektif. Dengan mengetahui potensi curah hujan 
                            tinggi, masyarakat dan pemerintah dapat:
                        </p>
                        <ul>
                            <li>Mempersiapkan evakuasi lebih awal</li>
                            <li>Menyiapkan pompa dan alat pengendali banjir</li>
                            <li>Memberikan informasi kepada warga di daerah rawan</li>
                            <li>Mengurangi kerugian material dan korban jiwa</li>
                        </ul>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon icon-yellow">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h3>Pertanian dan Ekonomi</h3>
                    </div>
                    <div class="card-content">
                        <p>
                            Sektor pertanian sangat bergantung pada pola curah hujan. 
                            Prediksi yang akurat membantu:
                        </p>
                        <ul>
                            <li>Penentuan waktu tanam yang optimal</li>
                            <li>Pengaturan irigasi yang efisien</li>
                            <li>Pencegahan gagal panen akibat banjir atau kekeringan</li>
                            <li>Perencanaan produksi yang lebih baik</li>
                        </ul>
                        <p>
                            Untuk kota seperti Bandar Lampung, prediksi curah hujan juga 
                            membantu dalam perencanaan tata kota dan pengelolaan air.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Keamanan Masyarakat</h4>
                    <p>Melindungi warga dari risiko bencana alam dengan peringatan dini</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-city"></i>
                    </div>
                    <h4>Perencanaan Kota</h4>
                    <p>Membantu perencanaan infrastruktur dan tata kota yang tangguh banjir</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h4>Respons Cepat</h4>
                    <p>Memungkinkan respons cepat dari tim penanggulangan bencana</p>
                </div>
            </div>
        </section>
        
        <!-- KNN Algorithm Section -->
        <section class="content-section animate-in" style="animation-delay: 0.4s">
            <div class="section-title">
                <i class="fas fa-brain"></i>
                <h2>Algoritma K-Nearest Neighbors (KNN)</h2>
            </div>
            
            <div class="cards-grid">
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon icon-blue">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <h3>Cara Kerja KNN</h3>
                    </div>
                    <div class="card-content">
                        <p>
                            <strong>K-Nearest Neighbors (KNN)</strong> adalah algoritma machine learning 
                            sederhana namun powerful untuk prediksi dan klasifikasi.
                        </p>
                        <p><strong>Prinsip Kerja:</strong></p>
                        <ol style="padding-left: 20px; margin: 15px 0;">
                            <li>Menyimpan semua data training yang ada</li>
                            <li>Menghitung jarak antara data baru dengan semua data training</li>
                            <li>Memilih K data training terdekat (nearest neighbors)</li>
                            <li>Melakukan voting atau averaging dari nilai neighbors</li>
                            <li>Menentukan prediksi berdasarkan hasil voting/averaging</li>
                        </ol>
                        <p>
                            Dalam konteks prediksi curah hujan, KNN membandingkan kondisi 
                            cuaca saat ini dengan pola-pola historis untuk meramalkan 
                            curah hujan di masa depan.
                        </p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon icon-green">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h3>Keunggulan KNN untuk Prediksi Curah Hujan</h3>
                    </div>
                    <div class="card-content">
                        <ul>
                            <li><strong>Non-parametrik</strong>: Tidak membuat asumsi tentang distribusi data</li>
                            <li><strong>Sederhana</strong>: Mudah diimplementasikan dan dipahami</li>
                            <li><strong>Akurat</strong>: Hasil prediksi yang handal untuk data cuaca</li>
                            <li><strong>Adaptif</strong>: Dapat beradaptasi dengan pola cuaca yang berubah</li>
                            <li><strong>Real-time</strong>: Cocok untuk prediksi waktu nyata</li>
                            <li><strong>Multivariat</strong>: Dapat memproses banyak variabel cuaca sekaligus</li>
                        </ul>
                        <p style="margin-top: 15px;">
                            Sistem ini menggunakan KNN dengan optimasi parameter K dan 
                            weighting untuk akurasi maksimal di wilayah Bandar Lampung.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Project Info Section -->
        <section class="content-section animate-in" style="animation-delay: 0.5s">
            <div class="section-title">
                <i class="fas fa-graduation-cap"></i>
                <h2>Informasi Project Skripsi</h2>
            </div>
            
            <div class="developer-card">
                <div class="developer-avatar">
                <img src="{{ asset('images/gabriel.png') }}" alt="Gabriel Adetya Utomo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                </div>
                <div class="developer-info">
                    <h3>Gabriel Adetya Utomo</h3>
                    <p>Mahasiswa Teknik Informatika</p>
                    <div class="university-badge">
                        <i class="fas fa-university"></i>
                        Universitas IIB Darmajaya
                    </div>
                    <p style="margin-top: 20px; font-size: 1rem; opacity: 0.8;">
                        Skripsi ini dikembangkan sebagai syarat kelulusan 
                        Program Studi Teknik Informatika dengan judul:
                    </p>
                    <p style="font-size: 1.2rem; font-weight: 600; margin-top: 10px;">
                        "Implementasi Algoritma K-Nearest Neighbor (K-NN) Untuk Prediksi Curah Hujan Di Bandar Lampung Berbasis Mobile"
                    </p>
                </div>
            </div>
            
            <div class="features-grid" style="margin-top: 30px;">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4>Tujuan Penelitian</h4>
                    <p>Mengembangkan sistem prediksi curah hujan yang akurat untuk wilayah Bandar Lampung</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h4>Metodologi</h4>
                    <p>Machine Learning dengan algoritma KNN, data historis BMKG, dan real-time monitoring</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Manfaat</h4>
                    <p>Memberikan solusi teknologi untuk mitigasi bencana banjir di masyarakat</p>
                </div>
            </div>
        </section>
        
        <!-- Features Section -->
        <section class="content-section animate-in" style="animation-delay: 0.6s">
            <div class="section-title">
                <i class="fas fa-star"></i>
                <h2>Fitur Utama SkyCast Intelligence</h2>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h4>Peta Interaktif</h4>
                    <p>Visualisasi data curah hujan di 20 kecamatan Bandar Lampung secara real-time</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-area"></i>
                    </div>
                    <h4>Prediksi Akurat</h4>
                    <p>Prediksi menggunakan algoritma KNN dengan akurasi mencapai 82%</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h4>Peringatan Dini</h4>
                    <p>Sistem notifikasi otomatis untuk potensi banjir berdasarkan prediksi</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h4>Data Historis</h4>
                    <p>Akses data curah hujan historis untuk analisis tren dan pola</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Responsif</h4>
                    <p>Antarmuka yang optimal untuk desktop, tablet, dan smartphone</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <h4>Ekspor Data</h4>
                    <p>Fitur ekspor data dalam format PDF dan Excel untuk laporan</p>
                </div>
            </div>
        </section>
        
        <!-- Footer -->
        <footer class="about-footer animate-in" style="animation-delay: 0.7s">
            <p>SkyCast Intelligence • Sistem Prediksi Curah Hujan Bandar Lampung</p>
            <p style="margin-top: 8px; font-size: 0.85rem; color: var(--gray);">
                <i class="fas fa-shield-alt"></i> Menggunakan algoritma KNN

            </p>
            <div class="footer-links">
                <a href="{{ route('dashboard') }}" class="footer-link">Dashboard</a>
                <a href="{{ route('predictions.knn.index') }}" class="footer-link">Buat Prediksi</a>
                <a href="{{ route('map.index') }}" class="footer-link">Lihat Peta</a>
            </div>
            </p>
        </footer>
    </div>
    
    <script>
        // Rain animation
        function createRainAnimation() {
            const container = document.getElementById('rainAnimation');
            if (!container) return;
            
            for (let i = 0; i < 50; i++) {
                const raindrop = document.createElement('div');
                raindrop.className = 'raindrop';
                
                // Random position
                raindrop.style.left = `${Math.random() * 100}%`;
                raindrop.style.top = `${Math.random() * 100}%`;
                
                // Random speed and size
                const speed = 2 + Math.random() * 3;
                const size = 10 + Math.random() * 20;
                raindrop.style.height = `${size}px`;
                raindrop.style.animationDuration = `${speed}s`;
                raindrop.style.animationDelay = `${Math.random() * 2}s`;
                
                container.appendChild(raindrop);
            }
        }
        
        // Initialize animations
        document.addEventListener('DOMContentLoaded', function() {
            createRainAnimation();
            
            // Animate elements on scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });
            
            // Add animation to all content sections
            document.querySelectorAll('.content-section, .features-grid, .cards-grid').forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(element);
            });
            
            // Add floating animation to feature items
            document.querySelectorAll('.feature-item').forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
@extends('layouts.map')

@section('title', 'Peta Interaktif - SkyCast Intelligence')

@push('styles')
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
    
    .main-content {
        padding-top: 80px;
        min-height: calc(100vh - 120px);
    }
    
    .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), #4285f4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }
    
    .time-display {
        text-align: right;
    }
    
    .time {
        font-family: 'Roboto Mono', monospace;
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--dark);
    }
    
    .date {
        font-size: 0.85rem;
        color: var(--gray);
    }
    
    .page-header {
        background: linear-gradient(135deg, #1a73e8 0%, #4285f4 100%);
        color: white;
        padding: 40px 0;
        margin-bottom: 30px;
        border-radius: 0 0 20px 20px;
    }
    
    .page-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .page-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
    }
    
    .map-container {
        height: 600px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border: 3px solid white;
        position: relative;
    }
    
    #map {
        height: 100%;
        width: 100%;
        z-index: 1;
    }
    
    .map-controls {
        position: absolute;
        top: 20px;
        right: 20px;
        z-index: 1000;
        background: white;
        padding: 15px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        min-width: 250px;
    }
    
    .control-title {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--light-gray);
        font-size: 1.1rem;
    }
    
    .legend {
        margin-top: 15px;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .legend-color {
        width: 20px;
        height: 20px;
        border-radius: 4px;
        margin-right: 10px;
    }
    
    .legend-text {
        color: var(--gray);
    }
    
    .district-info {
        position: absolute;
        bottom: 20px;
        left: 20px;
        z-index: 1000;
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        min-width: 300px;
        display: none;
    }
    
    .info-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .district-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--dark);
    }
    
    .rainfall-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin: 10px 0;
    }
    
    .risk-indicator {
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }
    
    .risk-high { background: rgba(234, 67, 53, 0.1); color: var(--danger); }
    .risk-medium { background: rgba(251, 188, 5, 0.1); color: var(--accent); }
    .risk-low { background: rgba(52, 168, 83, 0.1); color: var(--secondary); }
    
    .wave-animation {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        z-index: 2;
        opacity: 0.6;
    }
    
    .wave {
        position: absolute;
        border-radius: 50%;
        border: 2px solid rgba(26, 115, 232, 0.3);
        animation: ripple 2s infinite;
    }
    
    @keyframes ripple {
        0% {
            width: 0;
            height: 0;
            opacity: 1;
        }
        100% {
            width: 100px;
            height: 100px;
            opacity: 0;
        }
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }
    
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.03);
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }
    
    .stat-title {
        font-size: 0.9rem;
        color: var(--gray);
        font-weight: 600;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--dark);
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    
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
    
    .district-list {
        max-height: 400px;
        overflow-y: auto;
        margin-top: 20px;
    }
    
    .district-item {
        padding: 12px 15px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .district-item:hover {
        background: var(--light-gray);
    }
    
    .district-item.active {
        background: rgba(26, 115, 232, 0.1);
        border-left: 4px solid var(--primary);
    }
    
    .district-rainfall {
        font-weight: 600;
        color: var(--primary);
    }
    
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .map-container {
            height: 400px;
        }
        
        .map-controls {
            position: relative;
            top: 0;
            right: 0;
            margin-bottom: 20px;
            width: 100%;
        }
        
        .district-info {
            position: relative;
            bottom: 0;
            left: 0;
            margin-top: 20px;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="page-title">
                        <i class="fas fa-map-marked-alt me-2"></i> Peta Interaktif
                    </h1>
                    <p class="page-subtitle">
                        Visualisasi data curah hujan dan risiko banjir di Bandar Lampung • Real-time monitoring dengan heatmap
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="action-buttons">
                        <a href="{{ route('predictions.knn.index') }}" class="btn-custom btn-primary-custom">
                            <i class="fas fa-calculator"></i> Buat Prediksi
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn-custom btn-outline-custom">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Statistics Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(26, 115, 232, 0.1); color: var(--primary);">
                    <i class="fas fa-cloud-rain"></i>
                </div>
                <div class="stat-title">Rata-rata Curah Hujan</div>
                <div class="stat-value" id="avgRainfall">145.2 mm</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(234, 67, 53, 0.1); color: var(--danger);">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-title">Area Risiko Tinggi</div>
                <div class="stat-value" id="highRiskAreas">3</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(52, 168, 83, 0.1); color: var(--secondary);">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-title">Kecamatan Aman</div>
                <div class="stat-value" id="safeAreas">7</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(251, 188, 5, 0.1); color: var(--accent);">
                    <i class="fas fa-thermometer-half"></i>
                </div>
                <div class="stat-title">Suhu Rata-rata</div>
                <div class="stat-value" id="avgTemperature">28.5°C</div>
            </div>
        </div>

        <!-- Main Map -->
        <div class="map-container">
            <div id="map"></div>
            
            <!-- Wave Animation Container -->
            <div class="wave-animation" id="waveAnimation"></div>
            
            <!-- Map Controls -->
            <div class="map-controls">
                <div class="control-title">
                    <i class="fas fa-sliders-h me-2"></i> Kontrol Peta
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="heatmapToggle" checked>
                    <label class="form-check-label" for="heatmapToggle">Tampilkan Heatmap</label>
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="districtToggle" checked>
                    <label class="form-check-label" for="districtToggle">Tampilkan Batas Kecamatan</label>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Intensitas Visualisasi</label>
                    <input type="range" class="form-range" id="intensitySlider" min="1" max="10" value="5">
                </div>
                
                <div class="legend">
                    <div class="control-title mb-2">Legenda</div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #ff0000;"></div>
                        <div class="legend-text">Risiko Tinggi (150+ mm)</div>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #ffa500;"></div>
                        <div class="legend-text">Risiko Sedang (100-150 mm)</div>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #00ff00;"></div>
                        <div class="legend-text">Risiko Rendah (0-100 mm)</div>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #0000ff;"></div>
                        <div class="legend-text">Gelombang Curah Hujan</div>
                    </div>
                </div>
            </div>
            
            <!-- District Info Panel -->
            <div class="district-info" id="districtInfo">
                <div class="info-header">
                    <div class="district-name" id="infoDistrictName">Pilih Kecamatan</div>
                    <button class="btn btn-sm btn-outline-secondary" onclick="closeDistrictInfo()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="infoContent">
                    <p class="text-muted">Klik pada peta untuk melihat informasi detail kecamatan</p>
                </div>
                <div class="action-buttons mt-3">
                    </button>
                </div>
            </div>
        </div>

        <!-- Districts List -->
        <div class="row mt-4">
            <div class="col-lg-8">
                <h4 class="mb-3">
                    <i class="fas fa-list me-2"></i> Daftar Kecamatan Bandar Lampung
                </h4>
                <div class="district-list">
                    <!-- Districts will be populated by JavaScript -->
                </div>
            </div>
            <div class="col-lg-4">
                <div class="stat-card h-100">
                    <div class="stat-icon" style="background: rgba(66, 133, 244, 0.1); color: #4285f4;">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h5 class="mb-3">Informasi Peta</h5>
                    <p class="text-muted">
                        Peta ini menampilkan data curah hujan real-time di 20 kecamatan Bandar Lampung. 
                        Warna heatmap menunjukkan intensitas curah hujan, sedangkan gelombang animasi 
                        menunjukkan pergerakan pola hujan.
                    </p>
                    <div class="action-buttons">
                        <button class="btn-custom btn-outline-custom" onclick="refreshMapData()">
                            <i class="fas fa-sync-alt"></i> Refresh Data
                        </button>
                        <button class="btn-custom btn-outline-custom" onclick="downloadMapData()">
                            <i class="fas fa-download"></i> Ekspor Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notification -->
    <div class="notification" id="notification"></div>
@endsection

@push('scripts')
<script>
    // Data kecamatan Bandar Lampung dengan curah hujan
    const districtsData = [
        { 
            name: "Teluk Betung Barat", 
            lat: -5.4500, 
            lng: 105.2625,
            rainfall: 156,
            risk: "high",
            temperature: 28.5,
            humidity: 78,
            population: 85000,
            area: "24.5 km²"
        },
        { 
            name: "Teluk Betung Selatan", 
            lat: -5.4425, 
            lng: 105.2700,
            rainfall: 142,
            risk: "medium",
            temperature: 28.3,
            humidity: 80,
            population: 72000,
            area: "18.2 km²"
        },
        { 
            name: "Teluk Betung Utara", 
            lat: -5.4325, 
            lng: 105.2575,
            rainfall: 135,
            risk: "medium",
            temperature: 28.7,
            humidity: 76,
            population: 68000,
            area: "22.8 km²"
        },
        { 
            name: "Panjang", 
            lat: -5.4750, 
            lng: 105.3125,
            rainfall: 168,
            risk: "high",
            temperature: 28.2,
            humidity: 82,
            population: 95000,
            area: "31.5 km²"
        },
        { 
            name: "Tanjung Karang Barat", 
            lat: -5.4150, 
            lng: 105.2450,
            rainfall: 128,
            risk: "medium",
            temperature: 28.8,
            humidity: 75,
            population: 88000,
            area: "19.7 km²"
        },
        { 
            name: "Tanjung Karang Pusat", 
            lat: -5.4250, 
            lng: 105.2550,
            rainfall: 95,
            risk: "low",
            temperature: 29.0,
            humidity: 72,
            population: 92000,
            area: "15.3 km²"
        },
        { 
            name: "Tanjung Karang Timur", 
            lat: -5.4350, 
            lng: 105.2650,
            rainfall: 112,
            risk: "medium",
            temperature: 28.6,
            humidity: 77,
            population: 76000,
            area: "21.4 km²"
        },
        { 
            name: "Kedaton", 
            lat: -5.3850, 
            lng: 105.2425,
            rainfall: 88,
            risk: "low",
            temperature: 28.9,
            humidity: 74,
            population: 81000,
            area: "17.9 km²"
        },
        { 
            name: "Sukarame", 
            lat: -5.3650, 
            lng: 105.2900,
            rainfall: 145,
            risk: "medium",
            temperature: 28.4,
            humidity: 79,
            population: 69000,
            area: "26.3 km²"
        },
        { 
            name: "Sukabumi", 
            lat: -5.3950, 
            lng: 105.2750,
            rainfall: 92,
            risk: "low",
            temperature: 28.7,
            humidity: 76,
            population: 74000,
            area: "14.8 km²"
        },
        { 
            name: "Kemiling", 
            lat: -5.3750, 
            lng: 105.2250,
            rainfall: 138,
            risk: "medium",
            temperature: 28.5,
            humidity: 78,
            population: 83000,
            area: "23.6 km²"
        },
        { 
            name: "Rajabasa", 
            lat: -5.3550, 
            lng: 105.2350,
            rainfall: 162,
            risk: "high",
            temperature: 28.3,
            humidity: 81,
            population: 78000,
            area: "27.1 km²"
        },
        { 
            name: "Tanjung Senang", 
            lat: -5.3450, 
            lng: 105.2850,
            rainfall: 118,
            risk: "medium",
            temperature: 28.8,
            humidity: 75,
            population: 67000,
            area: "20.5 km²"
        },
        { 
            name: "Labuhan Ratu", 
            lat: -5.4050, 
            lng: 105.2950,
            rainfall: 154,
            risk: "high",
            temperature: 28.4,
            humidity: 80,
            population: 71000,
            area: "25.9 km²"
        },
        { 
            name: "Langkapura", 
            lat: -5.3650, 
            lng: 105.2050,
            rainfall: 98,
            risk: "low",
            temperature: 28.9,
            humidity: 73,
            population: 65000,
            area: "16.7 km²"
        },
        { 
            name: "Kedamaian", 
            lat: -5.4150, 
            lng: 105.2750,
            rainfall: 84,
            risk: "low",
            temperature: 29.1,
            humidity: 71,
            population: 59000,
            area: "13.4 km²"
        },
        { 
            name: "Teluk Betung Timur", 
            lat: -5.4550, 
            lng: 105.2850,
            rainfall: 148,
            risk: "medium",
            temperature: 28.6,
            humidity: 77,
            population: 77000,
            area: "22.1 km²"
        },
        { 
            name: "Bumi Waras", 
            lat: -5.4650, 
            lng: 105.2950,
            rainfall: 132,
            risk: "medium",
            temperature: 28.5,
            humidity: 78,
            population: 73000,
            area: "19.8 km²"
        },
        { 
            name: "Enggal", 
            lat: -5.4250, 
            lng: 105.2850,
            rainfall: 106,
            risk: "low",
            temperature: 28.7,
            humidity: 76,
            population: 68000,
            area: "15.6 km²"
        },
        { 
            name: "Way Halim", 
            lat: -5.3950, 
            lng: 105.3050,
            rainfall: 176,
            risk: "high",
            temperature: 28.2,
            humidity: 83,
            population: 82000,
            area: "29.3 km²"
        }
    ];

    // Global variables
    let map;
    let heatmapLayer;
    let districtLayers = [];
    let currentDistrict = null;
    let waves = [];

    // Initialize map
    function initMap() {
        // Center map on Bandar Lampung
        map = L.map('map').setView([-5.429, 105.262], 12);
        
        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);
        
        // Add fullscreen control
        L.control.fullscreen({
            position: 'topleft',
            title: 'Tampilan Layar Penuh',
            titleCancel: 'Keluar Layar Penuh'
        }).addTo(map);
        
        // Initialize heatmap
        initHeatmap();
        
        // Add district markers
        addDistrictMarkers();
        
        // Add district boundaries
        addDistrictBoundaries();
        
        // Populate district list
        populateDistrictList();
        
        // Update statistics
        updateStatistics();
    }
    
    // Initialize heatmap
    function initHeatmap() {
        const heatmapData = districtsData.map(district => [
            district.lat,
            district.lng,
            district.rainfall / 20 // Normalize for heatmap intensity
        ]);
        
        heatmapLayer = L.heatLayer(heatmapData, {
            radius: 25,
            blur: 15,
            maxZoom: 17,
            gradient: {
                0.1: '#00ff00',  // Green - low
                0.5: '#ffa500',  // Orange - medium
                1.0: '#ff0000'   // Red - high
            }
        }).addTo(map);
    }
    
    // Add district markers
    function addDistrictMarkers() {
        districtsData.forEach(district => {
            // Determine marker color based on risk
            let markerColor;
            if (district.risk === "high") markerColor = "#ff0000";
            else if (district.risk === "medium") markerColor = "#ffa500";
            else markerColor = "#00ff00";
            
            // Create custom marker
            const marker = L.circleMarker([district.lat, district.lng], {
                color: markerColor,
                fillColor: markerColor,
                fillOpacity: 0.5,
                radius: 10,
                weight: 2
            }).addTo(map);
            
            // Add popup
            marker.bindPopup(`
                <div style="min-width: 200px;">
                    <h5 style="margin: 0 0 10px 0;">${district.name}</h5>
                    <p style="margin: 5px 0;"><strong>Curah Hujan:</strong> ${district.rainfall} mm</p>
                    <p style="margin: 5px 0;"><strong>Risiko:</strong> <span class="risk-${district.risk}">${district.risk === "high" ? "Tinggi" : district.risk === "medium" ? "Sedang" : "Rendah"}</span></p>
                    <p style="margin: 5px 0;"><strong>Suhu:</strong> ${district.temperature}°C</p>
                    <button onclick="selectDistrict('${district.name}')" style="margin-top: 10px; padding: 5px 15px; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer;">
                        Lihat Detail
                    </button>
                </div>
            `);
            
            // Add click event
            marker.on('click', function() {
                selectDistrict(district.name);
                createWave(district.lat, district.lng, district.rainfall);
            });
            
            // Store marker reference
            districtLayers.push(marker);
        });
    }
    
    // Add district boundaries (simulated)
    function addDistrictBoundaries() {
        districtsData.forEach(district => {
            // Create a polygon around the marker (simulating district boundaries)
            const polygon = L.polygon([
                [district.lat - 0.01, district.lng - 0.01],
                [district.lat - 0.01, district.lng + 0.01],
                [district.lat + 0.01, district.lng + 0.01],
                [district.lat + 0.01, district.lng - 0.01]
            ], {
                color: '#1a73e8',
                weight: 2,
                fillOpacity: 0.05,
                dashArray: '5, 5'
            }).addTo(map);
            
            // Store polygon reference
            districtLayers.push(polygon);
            
            // Toggle visibility based on checkbox
            document.getElementById('districtToggle').addEventListener('change', function() {
                if (this.checked) {
                    polygon.addTo(map);
                } else {
                    map.removeLayer(polygon);
                }
            });
        });
    }
    
    // Create wave animation
    function createWave(lat, lng, intensity) {
        const waveContainer = document.getElementById('waveAnimation');
        const wave = document.createElement('div');
        wave.className = 'wave';
        wave.style.left = '50%';
        wave.style.top = '50%';
        wave.style.transform = 'translate(-50%, -50%)';
        wave.style.borderColor = `rgba(0, 0, 255, ${intensity / 200})`;
        
        waveContainer.appendChild(wave);
        waves.push(wave);
        
        // Remove wave after animation
        setTimeout(() => {
            wave.remove();
            waves = waves.filter(w => w !== wave);
        }, 2000);
        
        // Pan map to the location
        map.panTo([lat, lng]);
    }
    
    // Select district and show info
    function selectDistrict(districtName) {
        const district = districtsData.find(d => d.name === districtName);
        if (!district) return;
        
        currentDistrict = district;
        
        // Update info panel
        document.getElementById('infoDistrictName').textContent = district.name;
        document.getElementById('districtInfo').style.display = 'block';
        
        // Create risk badge
        let riskBadge, riskText;
        if (district.risk === "high") {
            riskBadge = '<span class="risk-indicator risk-high">RISIKO TINGGI</span>';
            riskText = "Area ini memiliki risiko banjir tinggi. Waspada!";
        } else if (district.risk === "medium") {
            riskBadge = '<span class="risk-indicator risk-medium">RISIKO SEDANG</span>';
            riskText = "Area ini memiliki risiko banjir sedang. Tetap waspada.";
        } else {
            riskBadge = '<span class="risk-indicator risk-low">RISIKO RENDAH</span>';
            riskText = "Area ini relatif aman dari risiko banjir.";
        }
        
        // Update content
        document.getElementById('infoContent').innerHTML = `
            <div class="rainfall-value">${district.rainfall} mm</div>
            ${riskBadge}
            <p class="mt-2">${riskText}</p>
            <div class="row mt-3">
                <div class="col-6">
                    <p><i class="fas fa-thermometer-half me-2"></i> <strong>Suhu:</strong> ${district.temperature}°C</p>
                    <p><i class="fas fa-tint me-2"></i> <strong>Kelembaban:</strong> ${district.humidity}%</p>
                </div>
                <div class="col-6">
                    <p><i class="fas fa-users me-2"></i> <strong>Populasi:</strong> ${district.population.toLocaleString()}</p>
                    <p><i class="fas fa-arrows-alt me-2"></i> <strong>Luas:</strong> ${district.area}</p>
                </div>
            </div>
        `;
        
        // Update active state in list
        document.querySelectorAll('.district-item').forEach(item => {
            item.classList.remove('active');
            if (item.dataset.district === districtName) {
                item.classList.add('active');
            }
        });
        
        showNotification(`Menampilkan data ${district.name}`, 'info');
    }
    
    // Close district info
    function closeDistrictInfo() {
        document.getElementById('districtInfo').style.display = 'none';
        currentDistrict = null;
    }
    
    // View street view
    function viewStreetView() {
        if (!currentDistrict) {
            showNotification('Pilih kecamatan terlebih dahulu', 'warning');
            return;
        }
        
        // In a real app, this would redirect to street view page
        showNotification(`Membuka Street View ${currentDistrict.name}...`, 'info');
        
        // Simulate API call
        setTimeout(() => {
            window.location.href = "{{ route('map.street-view') }}?district=" + encodeURIComponent(currentDistrict.name);
        }, 1000);
    }
    
    // View historical data
    function viewHistoricalData() {
        if (!currentDistrict) {
            showNotification('Pilih kecamatan terlebih dahulu', 'warning');
            return;
        }
        
        showNotification(`Membuka data historis ${currentDistrict.name}...`, 'info');
        // In real app, this would open a modal or new page
    }
    
    // Populate district list
    function populateDistrictList() {
        const container = document.querySelector('.district-list');
        container.innerHTML = '';
        
        districtsData.forEach(district => {
            const item = document.createElement('div');
            item.className = 'district-item';
            item.dataset.district = district.name;
            item.innerHTML = `
                <div>
                    <strong>${district.name}</strong>
                    <div class="text-muted" style="font-size: 0.85rem;">
                        <i class="fas fa-cloud-rain me-1"></i> ${district.rainfall} mm • 
                        <i class="fas fa-thermometer-half me-1"></i> ${district.temperature}°C
                    </div>
                </div>
                <div class="district-rainfall">
                    ${district.rainfall} mm
                </div>
            `;
            
            item.addEventListener('click', () => {
                selectDistrict(district.name);
                createWave(district.lat, district.lng, district.rainfall);
            });
            
            container.appendChild(item);
        });
    }
    
    // Update statistics
    function updateStatistics() {
        const totalRainfall = districtsData.reduce((sum, district) => sum + district.rainfall, 0);
        const avgRainfall = (totalRainfall / districtsData.length).toFixed(1);
        const highRiskCount = districtsData.filter(d => d.risk === "high").length;
        const safeCount = districtsData.filter(d => d.risk === "low").length;
        const avgTemp = (districtsData.reduce((sum, district) => sum + district.temperature, 0) / districtsData.length).toFixed(1);
        
        document.getElementById('avgRainfall').textContent = `${avgRainfall} mm`;
        document.getElementById('highRiskAreas').textContent = highRiskCount;
        document.getElementById('safeAreas').textContent = safeCount;
        document.getElementById('avgTemperature').textContent = `${avgTemp}°C`;
    }
    
    // Refresh map data
    function refreshMapData() {
        showNotification('Memperbarui data peta...', 'info');
        
        // Simulate data refresh
        setTimeout(() => {
            districtsData.forEach(district => {
                // Randomly update rainfall data
                district.rainfall += Math.floor(Math.random() * 20) - 10;
                district.rainfall = Math.max(60, Math.min(180, district.rainfall));
                
                // Update risk level
                if (district.rainfall > 150) district.risk = "high";
                else if (district.rainfall > 100) district.risk = "medium";
                else district.risk = "low";
            });
            
            // Re-initialize heatmap with new data
            if (map.hasLayer(heatmapLayer)) {
                map.removeLayer(heatmapLayer);
            }
            initHeatmap();
            
            // Update statistics
            updateStatistics();
            
            // Re-populate list
            populateDistrictList();
            
            showNotification('Data peta berhasil diperbarui!', 'success');
        }, 1500);
    }
    
    // Download map data
    function downloadMapData() {
        showNotification('Mengekspor data peta...', 'info');
        
        // Create CSV content
        let csv = 'Kecamatan,Latitude,Longitude,Curah Hujan (mm),Risiko,Suhu (°C),Kelembaban (%),Populasi,Luas\n';
        districtsData.forEach(district => {
            csv += `${district.name},${district.lat},${district.lng},${district.rainfall},${district.risk},${district.temperature},${district.humidity},${district.population},${district.area}\n`;
        });
        
        // Create download link
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'skycast_data_bandarlampung.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        
        showNotification('Data berhasil diunduh!', 'success');
    }
    
    // Show notification
    function showNotification(message, type = 'info') {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.style.display = 'block';
        
        // Set color based on type
        if (type === 'success') {
            notification.style.background = 'var(--secondary)';
        } else if (type === 'warning') {
            notification.style.background = 'var(--accent)';
        } else if (type === 'error') {
            notification.style.background = 'var(--danger)';
        } else {
            notification.style.background = 'var(--primary)';
        }
        
        // Auto hide
        setTimeout(() => {
            notification.style.display = 'none';
        }, 3000);
    }
    
    // Event listeners for controls
    document.getElementById('heatmapToggle').addEventListener('change', function() {
        if (this.checked) {
            heatmapLayer.addTo(map);
        } else {
            map.removeLayer(heatmapLayer);
        }
    });
    
    document.getElementById('intensitySlider').addEventListener('input', function() {
        if (heatmapLayer) {
            heatmapLayer.setOptions({ radius: this.value * 5 });
        }
    });
    
    // Initialize map when DOM is loaded
    document.addEventListener('DOMContentLoaded', initMap);
</script>
@endpush
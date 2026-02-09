@extends('layouts.map')

@section('title', 'Street View - SkyCast Intelligence')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);
        color: white;
        padding: 30px 0;
        margin-bottom: 30px;
        border-radius: 0 0 20px 20px;
    }
    
    .page-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .street-view-container {
        height: 600px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        margin-bottom: 30px;
        position: relative;
    }
    
    #streetView {
        width: 100%;
        height: 100%;
    }
    
    .controls-overlay {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.9);
        padding: 15px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        min-width: 250px;
        backdrop-filter: blur(10px);
    }
    
    .district-select {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        margin-bottom: 15px;
    }
    
    .weather-overlay {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.9);
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(10px);
    }
    
    .weather-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .weather-stat {
        text-align: center;
    }
    
    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.9rem;
        color: var(--gray);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .rain-effect {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        z-index: 500;
        opacity: 0.3;
    }
    
    .raindrop {
        position: absolute;
        width: 2px;
        height: 15px;
        background: #4285f4;
        animation: fall linear infinite;
    }
    
    @keyframes fall {
        to {
            transform: translateY(100vh);
        }
    }
    
    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        border-radius: 20px;
    }
    
    .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #e2e8f0;
        border-top-color: var(--primary);
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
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
                        <i class="fas fa-street-view me-2"></i> Street View
                    </h1>
                    <p class="mb-0" style="opacity: 0.9;">
                        Visualisasi 360° kondisi jalan dan lingkungan di Bandar Lampung
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="action-buttons">
                        <a href="{{ route('map.index') }}" class="btn-custom btn-outline-custom" style="background: rgba(255, 255, 255, 0.2); border-color: white; color: white;">
                            <i class="fas fa-arrow-left"></i> Kembali ke Peta
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Street View Container -->
        <div class="street-view-container">
            <div id="streetView"></div>
            
            <!-- Loading Overlay -->
            <div class="loading-overlay" id="loadingOverlay">
                <div class="spinner"></div>
                <div class="ms-3">Memuat Street View...</div>
            </div>
            
            <!-- Controls Overlay -->
            <div class="controls-overlay">
                <h5 class="mb-3"><i class="fas fa-map-marker-alt me-2"></i> Pilih Lokasi</h5>
                <select class="district-select" id="districtSelect">
                    <option value="">Pilih Kecamatan</option>
                    <option value="telukbetung">Teluk Betung Barat</option>
                    <option value="panjang">Panjang</option>
                    <option value="tanjungkarang">Tanjung Karang Pusat</option>
                    <option value="kedaton">Kedaton</option>
                    <option value="sukarame">Sukarame</option>
                    <option value="rajabasa">Rajabasa</option>
                    <option value="wayhalim">Way Halim</option>
                </select>
                
                <div class="action-buttons">
                    <button class="btn-custom btn-primary-custom" onclick="refreshStreetView()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="btn-custom btn-outline-custom" onclick="captureView()">
                        <i class="fas fa-camera"></i> Capture
                    </button>
                </div>
            </div>
            
            <!-- Weather Overlay -->
            <div class="weather-overlay">
                <h5 class="mb-3"><i class="fas fa-cloud-sun me-2"></i> Kondisi Cuaca Saat Ini</h5>
                <div class="weather-stats" id="weatherStats">
                    <!-- Weather data will be populated here -->
                </div>
            </div>
            
            <!-- Rain Effect -->
            <div class="rain-effect" id="rainEffect"></div>
        </div>
        
        <!-- Information Section -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card-custom">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-info-circle me-2"></i> Informasi Lokasi
                        </h5>
                        <div id="locationInfo">
                            <p class="text-muted">Pilih kecamatan untuk melihat informasi detail lokasi</p>
                        </div>
                        
                        <div class="action-buttons mt-3">
                            <button class="btn-custom btn-primary-custom" onclick="viewOnMap()">
                                <i class="fas fa-map-marked-alt"></i> Lihat di Peta
                            </button>
                            <button class="btn-custom btn-outline-custom" onclick="getDirections()">
                                <i class="fas fa-directions"></i> Petunjuk Arah
                            </button>
                            <button class="btn-custom btn-outline-custom" onclick="reportIssue()">
                                <i class="fas fa-flag"></i> Laporkan Masalah
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card-custom">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-lightbulb me-2"></i> Tips & Informasi
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <small>Street View menunjukkan kondisi jalan terkini</small>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                <small>Area merah menandakan risiko banjir tinggi</small>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-cloud-rain text-primary me-2"></i>
                                <small>Animasi hujan sesuai dengan data curah hujan</small>
                            </li>
                            <li>
                                <i class="fas fa-history text-info me-2"></i>
                                <small>Data diperbarui setiap 30 menit</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Street View data for Bandar Lampung locations
    const streetViewData = {
        telukbetung: {
            lat: -5.4500,
            lng: 105.2625,
            heading: 180,
            pitch: 10,
            rainfall: 156,
            temperature: 28.5,
            humidity: 78,
            windSpeed: 12,
            description: "Kawasan Teluk Betung Barat dengan aktivitas pelabuhan dan perdagangan. Area ini rawan banjir rob saat air laut pasang."
        },
        panjang: {
            lat: -5.4750,
            lng: 105.3125,
            heading: 90,
            pitch: 5,
            rainfall: 168,
            temperature: 28.2,
            humidity: 82,
            windSpeed: 15,
            description: "Daerah Panjang dengan aktivitas industri dan permukiman padat. Memiliki sistem drainase yang perlu diperhatikan."
        },
        tanjungkarang: {
            lat: -5.4250,
            lng: 105.2550,
            heading: 270,
            pitch: 0,
            rainfall: 95,
            temperature: 29.0,
            humidity: 72,
            windSpeed: 8,
            description: "Pusat kota Bandar Lampung dengan aktivitas komersial dan pemerintahan. Infrastruktur drainase relatif baik."
        },
        kedaton: {
            lat: -5.3850,
            lng: 105.2425,
            heading: 45,
            pitch: 5,
            rainfall: 88,
            temperature: 28.9,
            humidity: 74,
            windSpeed: 10,
            description: "Kawasan permukiman dan pendidikan. Memiliki topografi yang relatif tinggi sehingga risiko banjir rendah."
        },
        sukarame: {
            lat: -5.3650,
            lng: 105.2900,
            heading: 135,
            pitch: -5,
            rainfall: 145,
            temperature: 28.4,
            humidity: 79,
            windSpeed: 14,
            description: "Daerah dengan campuran permukiman dan lahan pertanian. Perlu waspada terhadap genangan air di area persawahan."
        },
        rajabasa: {
            lat: -5.3550,
            lng: 105.2350,
            heading: 0,
            pitch: 10,
            rainfall: 162,
            temperature: 28.3,
            humidity: 81,
            windSpeed: 13,
            description: "Kawasan kampus dan permukiman. Beberapa titik rawan banjir akibat sedimentasi saluran air."
        },
        wayhalim: {
            lat: -5.3950,
            lng: 105.3050,
            heading: 315,
            pitch: 5,
            rainfall: 176,
            temperature: 28.2,
            humidity: 83,
            windSpeed: 16,
            description: "Area dengan curah hujan tertinggi. Memerlukan perhatian khusus pada sistem pengendalian banjir."
        }
    };

    let panorama;
    let currentLocation = 'telukbetung';

    // Initialize Street View
    function initStreetView() {
        // Get URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const districtParam = urlParams.get('district');
        
        if (districtParam) {
            // Find matching district
            const match = Object.keys(streetViewData).find(key => 
                streetViewData[key].description.toLowerCase().includes(districtParam.toLowerCase())
            );
            if (match) {
                currentLocation = match;
                document.getElementById('districtSelect').value = match;
            }
        }
        
        // Load static fallback (since we don't have Google Maps API key)
        loadStreetViewFallback(currentLocation);
    }
    
    // Load Street View for specific location (fallback without Google API)
    function loadStreetViewFallback(locationKey) {
        const location = streetViewData[locationKey];
        if (!location) return;
        
        currentLocation = locationKey;
        
        // Show loading
        document.getElementById('loadingOverlay').style.display = 'flex';
        
        // Use static image as fallback (in real app, use Google Street View API)
        const streetViewElement = document.getElementById('streetView');
        streetViewElement.innerHTML = `
            <div style="width:100%; height:100%; background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1588666309990-d68f08e3d4c6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
                background-size: cover;
                background-position: center;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.5rem;
                text-align: center;
                padding: 20px;">
                <div>
                    <i class="fas fa-street-view mb-3" style="font-size: 3rem;"></i>
                    <h3>Street View: ${document.getElementById('districtSelect').selectedOptions[0].text}</h3>
                    <p class="mt-3">Street View memerlukan Google Maps API key untuk fungsi lengkap.</p>
                    <p>Koordinat: ${location.lat.toFixed(4)}, ${location.lng.toFixed(4)}</p>
                    <button class="btn btn-primary mt-3" onclick="viewOnMap()">
                        <i class="fas fa-map-marked-alt me-2"></i> Lihat di Peta
                    </button>
                </div>
            </div>
        `;
        
        // Update weather info
        updateWeatherInfo(location);
        
        // Update location info
        updateLocationInfo(locationKey, location);
        
        // Create rain effect based on rainfall
        createRainEffect(location.rainfall);
        
        // Hide loading after a delay
        setTimeout(() => {
            document.getElementById('loadingOverlay').style.display = 'none';
        }, 1000);
    }
    
    // Update weather information
    function updateWeatherInfo(location) {
        const container = document.getElementById('weatherStats');
        
        // Determine rain intensity
        let rainIntensity = 'Ringan';
        if (location.rainfall > 150) rainIntensity = 'Lebat';
        else if (location.rainfall > 100) rainIntensity = 'Sedang';
        
        container.innerHTML = `
            <div class="weather-stat">
                <div class="stat-value">${location.rainfall} mm</div>
                <div class="stat-label">Curah Hujan</div>
                <small class="text-muted">${rainIntensity}</small>
            </div>
            <div class="weather-stat">
                <div class="stat-value">${location.temperature}°C</div>
                <div class="stat-label">Suhu</div>
            </div>
            <div class="weather-stat">
                <div class="stat-value">${location.humidity}%</div>
                <div class="stat-label">Kelembaban</div>
            </div>
            <div class="weather-stat">
                <div class="stat-value">${location.windSpeed} km/h</div>
                <div class="stat-label">Kecepatan Angin</div>
            </div>
        `;
    }
    
    // Update location information
    function updateLocationInfo(locationKey, location) {
        const container = document.getElementById('locationInfo');
        const districtName = document.getElementById('districtSelect').selectedOptions[0].text;
        
        container.innerHTML = `
            <h6 class="fw-bold">${districtName}</h6>
            <p>${location.description}</p>
            <div class="row mt-3">
                <div class="col-6">
                    <p><i class="fas fa-map-pin me-2"></i> <strong>Koordinat:</strong> ${location.lat.toFixed(4)}, ${location.lng.toFixed(4)}</p>
                    <p><i class="fas fa-cloud-rain me-2"></i> <strong>Intensitas Hujan:</strong> ${location.rainfall} mm</p>
                </div>
                <div class="col-6">
                    <p><i class="fas fa-thermometer-half me-2"></i> <strong>Suhu:</strong> ${location.temperature}°C</p>
                    <p><i class="fas fa-wind me-2"></i> <strong>Angin:</strong> ${location.windSpeed} km/h</p>
                </div>
            </div>
        `;
    }
    
    // Create rain effect
    function createRainEffect(intensity) {
        const container = document.getElementById('rainEffect');
        container.innerHTML = '';
        
        // Number of raindrops based on intensity
        const dropCount = Math.min(100, Math.floor(intensity / 2));
        
        for (let i = 0; i < dropCount; i++) {
            const drop = document.createElement('div');
            drop.className = 'raindrop';
            drop.style.left = Math.random() * 100 + '%';
            drop.style.animationDuration = (Math.random() * 2 + 1) + 's';
            drop.style.animationDelay = Math.random() * 2 + 's';
            drop.style.opacity = Math.random() * 0.5 + 0.3;
            container.appendChild(drop);
        }
        
        // Adjust opacity based on intensity
        container.style.opacity = Math.min(0.5, intensity / 300);
    }
    
    // Refresh Street View
    function refreshStreetView() {
        const selectedLocation = document.getElementById('districtSelect').value;
        if (selectedLocation) {
            loadStreetViewFallback(selectedLocation);
            showNotification('Memuat ulang Street View...', 'info');
        }
    }
    
    // Capture current view
    function captureView() {
        showNotification('Menyimpan tangkapan layar...', 'info');
        
        // In a real app, this would capture the panorama
        setTimeout(() => {
            showNotification('Tangkapan layar berhasil disimpan!', 'success');
            
            // Simulate download
            const link = document.createElement('a');
            link.href = '#';
            link.download = `streetview_${currentLocation}_${new Date().toISOString().slice(0,10)}.jpg`;
            link.click();
        }, 1000);
    }
    
    // View on main map
    function viewOnMap() {
        const location = streetViewData[currentLocation];
        if (location) {
            window.location.href = "{{ route('map.index') }}?lat=" + location.lat + "&lng=" + location.lng;
        }
    }
    
    // Get directions
    function getDirections() {
        const location = streetViewData[currentLocation];
        if (location) {
            // Open Google Maps directions
            const url = `https://www.google.com/maps/dir/?api=1&destination=${location.lat},${location.lng}`;
            window.open(url, '_blank');
        }
    }
    
    // Report issue
    function reportIssue() {
        showNotification('Membuka formulir pelaporan...', 'info');
        
        // In a real app, this would open a modal or form
        setTimeout(() => {
            const issue = prompt('Deskripsikan masalah yang ditemukan:');
            if (issue) {
                showNotification('Laporan berhasil dikirim!', 'success');
            }
        }, 500);
    }
    
    // Event listeners
    document.getElementById('districtSelect').addEventListener('change', function() {
        if (this.value) {
            loadStreetViewFallback(this.value);
        }
    });
    
    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', initStreetView);
</script>
@endpush
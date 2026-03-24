<!-- resources/views/predictions/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold mb-3" style="background: linear-gradient(90deg, #1e40af, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="fas fa-magic me-3"></i>
                Prediksi Cuaca Mendatang
            </h1>
            <p class="lead text-muted">Prediksi cuaca menggunakan algoritma KNN berdasarkan data historis BMKG</p>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Form Input -->
        <div class="col-lg-6 mb-4">
            <div class="weather-card p-4 h-100">
                <h4 class="mb-4"><i class="fas fa-sliders-h me-2"></i>Parameter Prediksi</h4>
                
                <form id="prediction-form" action="{{ route('predict.calculate') }}" method="POST">
                    @csrf
                    
                    <!-- Kecamatan Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-map-marker-alt me-2"></i>Pilih Kecamatan
                        </label>
                        <select class="form-select form-select-lg" name="kecamatan" required>
                            <option value="">-- Pilih Kecamatan --</option>
                            @php
                                $kecamatans = [
                                    'Rajabasa', 'Teluk Betung Selatan', 'Kedamaian', 'Sukarame',
                                    'Sukabumi', 'Panjang', 'Teluk Betung Timur', 'Bumi Waras',
                                    'Tanjung Karang Timur', 'Tanjung Karang Barat', 'Kemiling',
                                    'Enggal', 'Teluk Betung Utara', 'Tanjung Karang Pusat'
                                ];
                            @endphp
                            @foreach($kecamatans as $kecamatan)
                                <option value="{{ $kecamatan }}">{{ $kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-alt me-2"></i>Prediksi Untuk Tanggal
                        </label>
                        <input type="date" 
                               class="form-control form-control-lg" 
                               name="prediction_date" 
                               id="prediction-date"
                               min="{{ date('Y-m-d') }}"
                               max="{{ date('Y-m-d', strtotime('+30 days')) }}"
                               required>
                        <small class="text-muted">Maksimal prediksi 30 hari ke depan</small>
                    </div>

                    <!-- Days Ahead -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-forward me-2"></i>Jumlah Hari Prediksi
                        </label>
                        <div class="d-flex align-items-center">
                            <input type="range" 
                                   class="form-range me-3" 
                                   name="days_ahead" 
                                   id="days-range"
                                   min="1" 
                                   max="30" 
                                   value="7"
                                   oninput="updateDaysValue(this.value)">
                            <span class="badge bg-primary fs-5" id="days-value">7 hari</span>
                        </div>
                    </div>

                    <!-- Current Conditions (Optional) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-cloud-sun me-2"></i>Kondisi Saat Ini (Opsional)
                        </label>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Suhu (°C)</label>
                                <input type="number" class="form-control" name="current_temperature" step="0.1" placeholder="Contoh: 27.5">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelembapan (%)</label>
                                <input type="number" class="form-control" name="current_humidity" step="0.1" placeholder="Contoh: 85">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kecepatan Angin (km/jam)</label>
                                <input type="number" class="form-control" name="current_wind_speed" step="0.1" placeholder="Contoh: 15">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Curah Hujan (mm)</label>
                                <input type="number" class="form-control" name="current_rainfall" step="0.1" placeholder="Contoh: 10.5">
                            </div>
                        </div>
                    </div>

                    <!-- Live Clock -->
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="fas fa-clock fa-2x me-3"></i>
                        <div>
                            <strong>Waktu Sekarang (WIB)</strong><br>
                            <span class="fs-5" id="prediction-clock">{{ date('H:i:s') }}</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-skycast btn-lg w-100" id="predict-button">
                            <i class="fas fa-bolt me-2"></i> Prediksi Sekarang
                        </button>
                        <div id="loading-spinner" class="mt-3" style="display: none;">
                            <div class="loading-spinner mx-auto"></div>
                            <p class="mt-2">Menganalisis data dengan algoritma KNN...</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Map -->
        <div class="col-lg-6 mb-4">
            <div class="weather-card p-0 h-100">
                <div class="p-3 border-bottom">
                    <h4 class="mb-0">
                        <i class="fas fa-map me-2"></i>
                        Peta Satelit Bandar Lampung
                    </h4>
                </div>
                <div class="map-container">
                    <div id="map"></div>
                </div>
                <div class="p-3 border-top">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Zoom dan tarik peta untuk melihat detail kecamatan. Klik marker untuk info.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    #days-range {
        height: 10px;
        border-radius: 5px;
    }
    
    #days-range::-webkit-slider-thumb {
        background: #3b82f6;
        width: 25px;
        height: 25px;
    }
    
    .kecamatan-marker {
        background: #3b82f6;
        color: white;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .kecamatan-marker:hover {
        transform: scale(1.2);
        background: #1e40af;
    }
</style>
@endpush

@push('scripts')
<!-- Leaflet Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update clock
    function updatePredictionClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        document.getElementById('prediction-clock').textContent = timeString;
    }
    setInterval(updatePredictionClock, 1000);
    updatePredictionClock();

    // Days range update
    window.updateDaysValue = function(value) {
        document.getElementById('days-value').textContent = value + ' hari';
    };

    // Initialize map
    const map = L.map('map').setView([-5.45, 105.27], 12);
    
    // Add satellite tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    // Add kecamatan markers
    const kecamatans = [
        { name: 'Rajabasa', lat: -5.36275, lng: 105.2297 },
        { name: 'Teluk Betung Selatan', lat: -5.45505, lng: 105.25803 },
        { name: 'Kedamaian', lat: -5.43291, lng: 105.27265 },
        { name: 'Sukarame', lat: -5.40631, lng: 105.25345 },
        { name: 'Sukabumi', lat: -5.40273, lng: 105.28375 },
        { name: 'Panjang', lat: -5.47791, lng: 105.28803 },
        { name: 'Teluk Betung Timur', lat: -5.45630, lng: 105.24563 },
        { name: 'Bumi Waras', lat: -5.43487, lng: 105.26758 },
        { name: 'Tanjung Karang Timur', lat: -5.42, lng: 105.26 },
        { name: 'Tanjung Karang Barat', lat: -5.41, lng: 105.25 },
        { name: 'Kemiling', lat: -5.38, lng: 105.21 },
        { name: 'Enggal', lat: -5.43, lng: 105.28 },
        { name: 'Teluk Betung Utara', lat: -5.44, lng: 105.29 },
        { name: 'Tanjung Karang Pusat', lat: -5.43, lng: 105.27 }
    ];

    kecamatans.forEach((kec, index) => {
        const marker = L.marker([kec.lat, kec.lng], {
            icon: L.divIcon({
                className: 'kecamatan-marker',
                html: `<i class="fas fa-map-pin"></i>`,
                iconSize: [35, 35]
            })
        }).addTo(map);
        
        marker.bindPopup(`
            <div class="text-center">
                <h6 class="fw-bold">${kec.name}</h6>
                <p class="mb-1">Lat: ${kec.lat.toFixed(5)}</p>
                <p class="mb-1">Lng: ${kec.lng.toFixed(5)}</p>
                <button onclick="selectKecamatan('${kec.name}')" class="btn btn-primary btn-sm mt-2">
                    <i class="fas fa-check me-1"></i> Pilih
                </button>
            </div>
        `);
    });

    // Form submission
    document.getElementById('prediction-form').addEventListener('submit', function(e) {
        const button = document.getElementById('predict-button');
        const spinner = document.getElementById('loading-spinner');
        
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses...';
        spinner.style.display = 'block';
        
        // Animation effect
        button.classList.add('animate__animated', 'animate__pulse');
    });
});

// Function to select kecamatan from map
function selectKecamatan(name) {
    const selectElement = document.querySelector('select[name="kecamatan"]');
    selectElement.value = name;
    
    // Show notification
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show mt-3';
    alertDiv.innerHTML = `
        <i class="fas fa-check-circle me-2"></i>
        Kecamatan <strong>${name}</strong> berhasil dipilih!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('#prediction-form').prepend(alertDiv);
    
    // Auto close after 3 seconds
    setTimeout(() => {
        const bsAlert = new bootstrap.Alert(alertDiv);
        bsAlert.close();
    }, 3000);
}
</script>
@endpush
@endsection
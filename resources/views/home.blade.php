<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Header dengan Animasi -->
    <div class="row mb-5 animate__animated animate__fadeInDown">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold mb-3" style="background: linear-gradient(90deg, #1e40af, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="fas fa-cloud-sun-rain me-3"></i>
                Prediksi Curah Hujan Bandar Lampung
            </h1>
            <p class="lead text-muted">SkyCast Intelligence - Sistem Prediksi Cuaca Berbasis AI dengan Algoritma KNN</p>
        </div>
    </div>

    <!-- Live Clock & Date -->
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <div class="weather-card p-4 text-center">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4><i class="fas fa-calendar-day me-2"></i>Tanggal & Waktu</h4>
                        <div class="clock-wib mt-3" id="home-clock">
                            {{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s') }}
                        </div>
                        <p class="text-muted mt-2">
                            {{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM YYYY') }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h4><i class="fas fa-map-marker-alt me-2"></i>Lokasi</h4>
                        <p class="h5 mt-3">Bandar Lampung, Indonesia</p>
                        <p class="text-muted">Koordinat: -5.45°, 105.27°</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Weather -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="weather-card p-4 rain-animation">
                <h3 class="mb-4"><i class="fas fa-cloud-rain me-2"></i>Kondisi Cuaca Saat Ini</h3>
                <div class="row" id="current-weather">
                    <!-- Data akan diisi oleh JavaScript -->
                    <div class="col text-center py-5">
                        <div class="loading-spinner"></div>
                        <p class="mt-3">Memuat data cuaca...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Weather Stats -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="weather-card p-4 h-100">
                <div class="text-center">
                    <div class="weather-icon text-primary mb-3">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h4>Curah Hujan</h4>
                    <h2 class="fw-bold" id="current-rainfall">-- mm</h2>
                    <p class="text-muted">Dalam 24 jam terakhir</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="weather-card p-4 h-100">
                <div class="text-center">
                    <div class="weather-icon text-warning mb-3">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <h4>Suhu</h4>
                    <h2 class="fw-bold" id="current-temperature">-- °C</h2>
                    <p class="text-muted">Rata-rata saat ini</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="weather-card p-4 h-100">
                <div class="text-center">
                    <div class="weather-icon text-info mb-3">
                        <i class="fas fa-wind"></i>
                    </div>
                    <h4>Kecepatan Angin</h4>
                    <h2 class="fw-bold" id="current-wind">-- km/jam</h2>
                    <p class="text-muted">Arah: <span id="wind-direction">--</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="weather-card p-4">
                <h4><i class="fas fa-chart-line me-2"></i>Trend Curah Hujan 7 Hari Terakhir</h4>
                <canvas id="rainfallChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update clock
    function updateHomeClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        document.getElementById('home-clock').textContent = timeString;
    }
    setInterval(updateHomeClock, 1000);
    updateHomeClock();

    // Fetch current weather data
    async function fetchWeatherData() {
        try {
            const response = await axios.get('/api/current-weather');
            const data = response.data;
            
            // Update DOM elements
            document.getElementById('current-rainfall').textContent = `${data.rainfall} mm`;
            document.getElementById('current-temperature').textContent = `${data.temperature} °C`;
            document.getElementById('current-wind').textContent = `${data.wind_speed} km/jam`;
            document.getElementById('wind-direction').textContent = data.wind_direction;
            
            // Update weather display
            document.getElementById('current-weather').innerHTML = `
                <div class="col-md-3 text-center">
                    <div class="weather-icon text-primary mb-2" style="font-size: 3rem;">
                        <i class="fas fa-${getWeatherIcon(data.condition)}"></i>
                    </div>
                    <h5>${data.condition}</h5>
                </div>
                <div class="col-md-3">
                    <p><i class="fas fa-temperature-high me-2"></i> Suhu: ${data.temperature}°C</p>
                    <p><i class="fas fa-tint me-2"></i> Kelembapan: ${data.humidity}%</p>
                </div>
                <div class="col-md-3">
                    <p><i class="fas fa-wind me-2"></i> Angin: ${data.wind_speed} km/jam</p>
                    <p><i class="fas fa-compass me-2"></i> Arah: ${data.wind_direction}</p>
                </div>
                <div class="col-md-3">
                    <p><i class="fas fa-cloud-rain me-2"></i> Curah Hujan: ${data.rainfall} mm</p>
                    <p><i class="fas fa-chart-bar me-2"></i> Tekanan: ${data.pressure} hPa</p>
                </div>
            `;
        } catch (error) {
            console.error('Error fetching weather data:', error);
            document.getElementById('current-weather').innerHTML = `
                <div class="col-12 text-center text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <p>Gagal memuat data cuaca. Silakan refresh halaman.</p>
                </div>
            `;
        }
    }

    function getWeatherIcon(condition) {
        const icons = {
            'Cerah': 'sun',
            'Berawan': 'cloud-sun',
            'Hujan Ringan': 'cloud-rain',
            'Hujan Sedang': 'cloud-showers-heavy',
            'Hujan Lebat': 'cloud-rain',
            'Badai': 'poo-storm'
        };
        return icons[condition] || 'cloud';
    }

    // Fetch historical data for chart
    async function fetchHistoricalData() {
        try {
            const response = await axios.get('/api/historical-data');
            const data = response.data;
            
            // Create chart
            const ctx = document.getElementById('rainfallChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Curah Hujan (mm)',
                        data: data.values,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Curah Hujan (mm)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Tanggal'
                            }
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Error fetching historical data:', error);
        }
    }

    // Initialize
    fetchWeatherData();
    fetchHistoricalData();
    
    // Refresh data every 5 minutes
    setInterval(fetchWeatherData, 300000);
});
</script>
@endpush
@endsection
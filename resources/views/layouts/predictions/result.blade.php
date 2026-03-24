<!-- resources/views/predictions/result.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold">
                        <i class="fas fa-chart-line me-2 text-primary"></i>
                        Hasil Prediksi
                    </h2>
                    <p class="text-muted mb-0">
                        Kecamatan: <strong>{{ $prediction->kecamatan }}</strong> | 
                        Tanggal Prediksi: <strong>{{ \Carbon\Carbon::parse($prediction->prediction_date)->format('d F Y') }}</strong>
                    </p>
                </div>
                <div class="text-end">
                    <a href="{{ route('predict.export', $prediction->id) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i> Export Excel
                    </a>
                    <a href="{{ route('predict.index') }}" class="btn btn-primary">
                        <i class="fas fa-redo me-2"></i> Prediksi Lagi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="prediction-result">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="display-4 fw-bold">{{ number_format($prediction->predicted_rainfall, 1) }}<small class="fs-6">mm</small></div>
                        <p class="mb-0"><i class="fas fa-tint me-1"></i> Curah Hujan</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-4 fw-bold">{{ number_format($prediction->predicted_temperature, 1) }}<small class="fs-6">°C</small></div>
                        <p class="mb-0"><i class="fas fa-thermometer-half me-1"></i> Suhu</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-4 fw-bold">{{ number_format($prediction->predicted_humidity, 1) }}<small class="fs-6">%</small></div>
                        <p class="mb-0"><i class="fas fa-water me-1"></i> Kelembapan</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-4 fw-bold">{{ number_format($prediction->flood_risk_level, 1) }}<small class="fs-6">%</small></div>
                        <p class="mb-0"><i class="fas fa-exclamation-triangle me-1"></i> Risiko Banjir</p>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <p class="mb-0">
                        <i class="fas fa-wind me-1"></i> 
                        Angin: {{ $prediction->predicted_wind_speed }} km/jam dari {{ $prediction->predicted_wind_direction }}
                    </p>
                    <small class="text-light">
                        <i class="fas fa-info-circle me-1"></i>
                        Algoritma: {{ json_decode($prediction->additional_data, true)['algorithm_used'] ?? 'KNN' }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Predictions -->
    <div class="row">
        <div class="col-12">
            <div class="weather-card p-4">
                <h4 class="mb-4">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Detail Prediksi {{ $prediction->days_ahead }} Hari
                </h4>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Tanggal</th>
                                <th>Curah Hujan (mm)</th>
                                <th>Suhu (°C)</th>
                                <th>Kelembapan (%)</th>
                                <th>Angin (km/jam)</th>
                                <th>Arah Angin</th>
                                <th>Risiko Banjir (%)</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allPredictions as $pred)
                            @php
                                $condition = '';
                                if ($pred['rainfall'] == 0) $condition = 'Cerah';
                                elseif ($pred['rainfall'] < 10) $condition = 'Berawan';
                                elseif ($pred['rainfall'] < 25) $condition = 'Hujan Ringan';
                                elseif ($pred['rainfall'] < 50) $condition = 'Hujan Sedang';
                                elseif ($pred['rainfall'] < 100) $condition = 'Hujan Lebat';
                                else $condition = 'Badai';
                                
                                $riskClass = '';
                                if ($pred['flood_risk'] < 30) $riskClass = 'bg-success';
                                elseif ($pred['flood_risk'] < 60) $riskClass = 'bg-warning';
                                else $riskClass = 'bg-danger';
                            @endphp
                            <tr>
                                <td><strong>{{ \Carbon\Carbon::parse($pred['date'])->format('d M Y') }}</strong></td>
                                <td>{{ number_format($pred['rainfall'], 1) }}</td>
                                <td>{{ number_format($pred['temperature'], 1) }}</td>
                                <td>{{ number_format($pred['humidity'], 1) }}</td>
                                <td>{{ number_format($pred['wind_speed'], 1) }}</td>
                                <td><i class="fas fa-arrow-up me-1" style="transform: rotate({{ $this->getWindDirectionAngle($pred['wind_direction']) }}deg);"></i> {{ $pred['wind_direction'] }}</td>
                                <td>
                                    <span class="badge {{ $riskClass }} rounded-pill">
                                        {{ number_format($pred['flood_risk'], 1) }}%
                                    </span>
                                </td>
                                <td>
                                    @if($condition == 'Cerah')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-sun me-1"></i> {{ $condition }}</span>
                                    @elseif($condition == 'Berawan')
                                        <span class="badge bg-secondary"><i class="fas fa-cloud me-1"></i> {{ $condition }}</span>
                                    @elseif(str_contains($condition, 'Hujan'))
                                        <span class="badge bg-info"><i class="fas fa-cloud-rain me-1"></i> {{ $condition }}</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-bolt me-1"></i> {{ $condition }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    <div class="alert alert-info">
                        <i class="fas fa-lightbulb me-2"></i>
                        <strong>Keterangan Risiko Banjir:</strong><br>
                        <span class="badge bg-success">Rendah (< 30%)</span>
                        <span class="badge bg-warning">Sedang (30-60%)</span>
                        <span class="badge bg-danger">Tinggi (> 60%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="weather-card p-4">
                <h4 class="mb-4">
                    <i class="fas fa-chart-area me-2"></i>
                    Grafik Prediksi Curah Hujan
                </h4>
                <canvas id="predictionChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Notes -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="weather-card p-4">
                <h5><i class="fas fa-info-circle me-2"></i> Informasi Prediksi</h5>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-calculator me-2 text-primary"></i> Menggunakan algoritma KNN dengan data historis BMKG</li>
                    <li><i class="fas fa-database me-2 text-primary"></i> Data training: {{ count($allPredictions) }} titik data</li>
                    <li><i class="fas fa-calendar-check me-2 text-primary"></i> Rentang prediksi: {{ $prediction->days_ahead }} hari</li>
                    <li><i class="fas fa-user me-2 text-primary"></i> Prediksi oleh: {{ $prediction->user->name }}</li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="weather-card p-4">
                <h5><i class="fas fa-download me-2"></i> Export Data</h5>
                <p class="mt-3">Data prediksi dapat diunduh dalam format Excel untuk analisis lebih lanjut.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('predict.export', $prediction->id) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i> Download Excel
                    </a>
                    <a href="#" class="btn btn-outline-primary" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> Cetak Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Prepare chart data
    const dates = @json(array_column($allPredictions, 'date'));
    const rainfall = @json(array_column($allPredictions, 'rainfall'));
    const floodRisk = @json(array_column($allPredictions, 'flood_risk'));
    
    // Format dates
    const formattedDates = dates.map(date => {
        const d = new Date(date);
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
    });
    
    // Create chart
    const ctx = document.getElementById('predictionChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: formattedDates,
            datasets: [
                {
                    label: 'Curah Hujan (mm)',
                    data: rainfall,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    yAxisID: 'y',
                    tension: 0.4
                },
                {
                    label: 'Risiko Banjir (%)',
                    data: floodRisk,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 3,
                    yAxisID: 'y1',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.parsed.y.toFixed(1);
                            if (context.datasetIndex === 0) {
                                label += ' mm';
                            } else {
                                label += ' %';
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Curah Hujan (mm)'
                    },
                    min: 0
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Risiko Banjir (%)'
                    },
                    min: 0,
                    max: 100,
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
});

// Helper function for wind direction icon rotation
function getWindDirectionAngle(direction) {
    const angles = {
        'Utara': 0,
        'Timur Laut': 45,
        'Timur': 90,
        'Tenggara': 135,
        'Selatan': 180,
        'Barat Daya': 225,
        'Barat': 270,
        'Barat Laut': 315
    };
    return angles[direction] || 0;
}
</script>
@endpush
@endsection
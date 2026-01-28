{{-- resources/views/layouts/predictions/knn.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-calculator"></i> Prediksi KNN
                    </h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Form Input -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Input Data Prediksi</h5>
                                </div>
                                <div class="card-body">
                                    @if(session('error'))
                                        <div class="alert alert-danger">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('predictions.knn.process') }}">
                                        @csrf
                                        
                                        <div class="form-group">
                                            <label for="temperature">Suhu (°C):</label>
                                            <input type="number" step="0.1" class="form-control" id="temperature" 
                                                   name="temperature" required placeholder="Contoh: 25.5">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="humidity">Kelembaban (%):</label>
                                            <input type="number" step="0.1" class="form-control" id="humidity" 
                                                   name="humidity" required placeholder="Contoh: 65.5">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="pressure">Tekanan (hPa):</label>
                                            <input type="number" step="0.1" class="form-control" id="pressure" 
                                                   name="pressure" required placeholder="Contoh: 1013.2">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="k">Nilai K:</label>
                                            <select class="form-control" id="k" name="k" required>
                                                <option value="3">3</option>
                                                <option value="5">5</option>
                                                <option value="7">7</option>
                                                <option value="9">9</option>
                                            </select>
                                            <small class="form-text text-muted">Jumlah tetangga terdekat untuk diprediksi</small>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-success btn-block">
                                            <i class="fas fa-play"></i> Jalankan Prediksi
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="mb-0">Informasi</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>K-Nearest Neighbors (KNN)</strong> adalah algoritma klasifikasi yang memprediksi kelas data baru berdasarkan kelas mayoritas dari K tetangga terdekat.</p>
                                    <ul>
                                        <li>Input: 3 fitur (suhu, kelembaban, tekanan)</li>
                                        <li>Output: Prediksi kondisi cuaca</li>
                                        <li>Kelas: Cerah, Berawan, Hujan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Hasil Prediksi -->
                        <div class="col-md-6">
                            @if(isset($predictionResult))
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="mb-0">Hasil Prediksi</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info">
                                            <h5>Kondisi Cuaca Diprediksi:</h5>
                                            <div class="text-center my-3">
                                                @if($predictionResult['predicted_class'] == 'Cerah')
                                                    <i class="fas fa-sun fa-4x text-warning mb-2"></i>
                                                    <h2><span class="badge badge-warning">CERAH</span></h2>
                                                @elseif($predictionResult['predicted_class'] == 'Berawan')
                                                    <i class="fas fa-cloud fa-4x text-secondary mb-2"></i>
                                                    <h2><span class="badge badge-secondary">BERAWAN</span></h2>
                                                @else
                                                    <i class="fas fa-cloud-rain fa-4x text-primary mb-2"></i>
                                                    <h2><span class="badge badge-primary">HUJAN</span></h2>
                                                @endif
                                            </div>
                                            
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Nilai K:</strong> {{ $predictionResult['k'] }}</p>
                                                    <p><strong>Input Suhu:</strong> {{ $predictionResult['input']['temperature'] }}°C</p>
                                                    <p><strong>Input Kelembaban:</strong> {{ $predictionResult['input']['humidity'] }}%</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Input Tekanan:</strong> {{ $predictionResult['input']['pressure'] }} hPa</p>
                                                    <p><strong>Akurasi:</strong> 
                                                        <span class="badge {{ $predictionResult['accuracy'] > 0.7 ? 'badge-success' : ($predictionResult['accuracy'] > 0.5 ? 'badge-warning' : 'badge-danger') }}">
                                                            {{ number_format($predictionResult['accuracy'] * 100, 1) }}%
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tabel Tetangga Terdekat -->
                                        <h6><i class="fas fa-users"></i> Tetangga Terdekat (Top 5):</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Jarak</th>
                                                        <th>Suhu</th>
                                                        <th>Kelembaban</th>
                                                        <th>Tekanan</th>
                                                        <th>Kelas</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($predictionResult['neighbors'] as $index => $neighbor)
                                                        @if($index < 5)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ number_format($neighbor['distance'], 4) }}</td>
                                                            <td>{{ $neighbor['temperature'] }}°C</td>
                                                            <td>{{ $neighbor['humidity'] }}%</td>
                                                            <td>{{ $neighbor['pressure'] }} hPa</td>
                                                            <td>
                                                                @if($neighbor['class'] == 'Cerah')
                                                                    <span class="badge badge-warning">{{ $neighbor['class'] }}</span>
                                                                @elseif($neighbor['class'] == 'Berawan')
                                                                    <span class="badge badge-secondary">{{ $neighbor['class'] }}</span>
                                                                @else
                                                                    <span class="badge badge-primary">{{ $neighbor['class'] }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Hasil Prediksi</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="fas fa-search fa-4x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada prediksi</h5>
                                        <p class="text-muted">Masukkan data dan klik "Jalankan Prediksi" untuk melihat hasil</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Data Training -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-database"></i> Contoh Data Training</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Suhu</th>
                                                    <th>Kelembaban</th>
                                                    <th>Tekanan</th>
                                                    <th>Kondisi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>28.5</td>
                                                    <td>60.0</td>
                                                    <td>1010.0</td>
                                                    <td><span class="badge badge-warning">Cerah</span></td>
                                                </tr>
                                                <tr>
                                                    <td>22.0</td>
                                                    <td>85.0</td>
                                                    <td>1005.0</td>
                                                    <td><span class="badge badge-primary">Hujan</span></td>
                                                </tr>
                                                <tr>
                                                    <td>25.0</td>
                                                    <td>70.0</td>
                                                    <td>1008.0</td>
                                                    <td><span class="badge badge-secondary">Berawan</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                    <button onclick="resetForm()" class="btn btn-outline-secondary float-right">
                        <i class="fas fa-redo"></i> Reset Form
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function resetForm() {
        document.getElementById('temperature').value = '';
        document.getElementById('humidity').value = '';
        document.getElementById('pressure').value = '';
        document.getElementById('k').value = '3';
        
        // Refresh halaman untuk menghapus hasil prediksi
        window.location.href = "{{ route('predictions.knn.index') }}";
    }

    // Validasi form sebelum submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const temp = parseFloat(document.getElementById('temperature').value);
        const humidity = parseFloat(document.getElementById('humidity').value);
        const pressure = parseFloat(document.getElementById('pressure').value);
        
        if (isNaN(temp) || isNaN(humidity) || isNaN(pressure)) {
            e.preventDefault();
            alert('Harap isi semua field dengan angka yang valid!');
            return false;
        }
        
        // Validasi range (opsional)
        if (temp < -50 || temp > 50) {
            e.preventDefault();
            alert('Suhu harus antara -50°C dan 50°C');
            return false;
        }
        
        if (humidity < 0 || humidity > 100) {
            e.preventDefault();
            alert('Kelembaban harus antara 0% dan 100%');
            return false;
        }
        
        if (pressure < 800 || pressure > 1100) {
            e.preventDefault();
            alert('Tekanan harus antara 800 hPa dan 1100 hPa');
            return false;
        }
    });
</script>
@endsection
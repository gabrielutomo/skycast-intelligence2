<!-- resources/views/auth/login.blade.php -->
@extends('layouts.auth')

@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Left Side - Animasi Curah Hujan -->
        <div class="col-md-7 d-none d-md-block position-relative overflow-hidden" 
             style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
            
            <!-- Animasi Tetesan Hujan -->
            <div class="rain-animation">
                @for($i = 1; $i <= 80; $i++)
                    <div class="raindrop" style="
                        left: {{ rand(0, 100) }}%;
                        animation-delay: {{ rand(0, 20) / 10 }}s;
                        animation-duration: {{ rand(5, 15) / 10 }}s;
                    "></div>
                @endfor
                
                <!-- Efek Kilat -->
                <div class="lightning"></div>
            </div>
            
            <!-- Animasi Awan -->
            <div class="cloud cloud-1"></div>
            <div class="cloud cloud-2"></div>
            <div class="cloud cloud-3"></div>
            
            <!-- Content -->
            <div class="position-absolute top-50 start-50 translate-middle text-white p-5" 
                 style="z-index: 10; width: 80%;">
                <div class="animate__animated animate__fadeInLeft">
                    <h1 class="display-3 fw-bold mb-4">
                        <i class="fas fa-cloud-sun-rain me-3"></i>
                        SkyCast Intelligence
                    </h1>
                    <p class="lead mb-4 opacity-75">
                        Sistem Prediksi Curah Hujan Bandar Lampung menggunakan 
                        <span class="fw-bold">Algoritma KNN</span> dan data 
                        <span class="fw-bold">BMKG</span> terbaru
                    </p>
                    
                    <div class="features mt-5">
                        <div class="row g-4">
                            <div class="col-lg-4">
                                <div class="feature-card p-3 rounded-3">
                                    <i class="fas fa-brain fa-2x mb-3"></i>
                                    <h5>AI Prediction</h5>
                                    <small>Algoritma KNN untuk prediksi akurat</small>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="feature-card p-3 rounded-3">
                                    <i class="fas fa-map-marked-alt fa-2x mb-3"></i>
                                    <h5>Live Maps</h5>
                                    <small>Peta interaktif kecamatan Bandar Lampung</small>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="feature-card p-3 rounded-3">
                                    <i class="fas fa-chart-line fa-2x mb-3"></i>
                                    <h5>Real-time Data</h5>
                                    <small>Data cuaca langsung dari BMKG</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Live Weather Info -->
            <div class="position-absolute bottom-0 start-0 p-4 text-white" style="z-index: 10;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-clock fa-2x me-3"></i>
                    <div>
                        <div class="h3 mb-0" id="login-clock">00:00:00</div>
                        <small>Waktu Indonesia Barat</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="col-md-5 d-flex align-items-center">
            <div class="container py-5 px-4">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!-- Logo Mobile -->
                        <div class="text-center d-md-none mb-5">
                            <div class="logo-icon animate__animated animate__pulse">
                                <i class="fas fa-cloud-sun-rain fa-3x text-primary"></i>
                            </div>
                            <h2 class="mt-3 fw-bold">SkyCast Intelligence</h2>
                        </div>
                        
                        <!-- Login Card -->
                        <div class="card border-0 shadow-lg animate__animated animate__fadeInRight">
                            <div class="card-body p-5">
                                <h2 class="text-center mb-4 fw-bold">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Login Account
                                </h2>
                                
                                @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    These credentials do not match our records.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endif
                                
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    
                                    <!-- Email Input -->
                                    <div class="mb-4">
                                        <label for="email" class="form-label fw-semibold">
                                            <i class="fas fa-envelope me-2"></i>Email Address
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-user text-primary"></i>
                                            </span>
                                            <input id="email" type="email" 
                                                   class="form-control border-start-0 @error('email') is-invalid @enderror" 
                                                   name="email" 
                                                   value="{{ old('email') }}" 
                                                   required 
                                                   autocomplete="email" 
                                                   autofocus
                                                   placeholder="Enter your email">
                                        </div>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                    <!-- Password Input -->
                                    <div class="mb-4">
                                        <label for="password" class="form-label fw-semibold">
                                            <i class="fas fa-lock me-2"></i>Password
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-key text-primary"></i>
                                            </span>
                                            <input id="password" type="password" 
                                                   class="form-control border-start-0 @error('password') is-invalid @enderror" 
                                                   name="password" 
                                                   required 
                                                   autocomplete="current-password"
                                                   placeholder="Enter your password">
                                            <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                    <!-- Remember Me & Forgot Password -->
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="remember">
                                                <i class="fas fa-check-circle me-1"></i> Remember Me
                                            </label>
                                        </div>
                                        @if (Route::has('password.request'))
                                        <a class="text-decoration-none" href="{{ route('password.request') }}">
                                            <i class="fas fa-question-circle me-1"></i> Forgot Password?
                                        </a>
                                        @endif
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                                            <i class="fas fa-sign-in-alt me-2"></i> Login Now
                                            <span class="login-spinner ms-2 d-none">
                                                <i class="fas fa-spinner fa-spin"></i>
                                            </span>
                                        </button>
                                    </div>
                                    
                                    <!-- Register Link -->
                                    <div class="text-center pt-3 border-top">
                                        <p class="mb-0">
                                            Don't have an account? 
                                            <a href="{{ route('register') }}" class="text-decoration-none fw-bold">
                                                <i class="fas fa-user-plus me-1"></i> Create Account
                                            </a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Weather Info -->
                            <div class="card-footer bg-transparent text-center py-3">
                                <small class="text-muted">
                                    <i class="fas fa-cloud-rain me-1"></i>
                                    Current Rain: <span id="current-rain">-- mm</span> | 
                                    <i class="fas fa-thermometer-half ms-2 me-1"></i>
                                    Temp: <span id="current-temp">-- °C</span>
                                </small>
                            </div>
                        </div>
                        
                        <!-- Copyright -->
                        <div class="text-center mt-4">
                            <p class="text-muted small">
                                <i class="fas fa-user me-1"></i> Gabriel Adetya Utomo | 
                                <i class="fas fa-envelope ms-2 me-1"></i> gabriel.2211010059@mail.darmajaya.ac.id
                            </p>
                            <p class="text-muted small">
                                <i class="fas fa-bug me-1"></i> Report bugs via email
                            </p>
                            <p class="text-muted mb-0">
                                &copy; {{ date('Y') }} SkyCast Intelligence. All rights reserved.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Animasi Hujan */
.rain-animation {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
}

.raindrop {
    position: absolute;
    width: 2px;
    height: 60px;
    background: linear-gradient(to bottom, transparent, rgba(255, 255, 255, 0.8));
    border-radius: 0 0 10px 10px;
    animation: fall linear infinite;
    transform-origin: top;
}

@keyframes fall {
    0% {
        transform: translateY(-100px) rotate(15deg);
        opacity: 0;
    }
    10% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        transform: translateY(100vh) rotate(15deg);
        opacity: 0;
    }
}

/* Efek Kilat */
.lightning {
    position: absolute;
    width: 100%;
    height: 100%;
    background: white;
    opacity: 0;
    animation: lightning 15s infinite;
}

@keyframes lightning {
    0%, 100% { opacity: 0; }
    1% { opacity: 0.3; }
    2% { opacity: 0; }
    3% { opacity: 0.5; }
    4% { opacity: 0; }
    50% { opacity: 0; }
}

/* Animasi Awan */
.cloud {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50px;
    animation: floatCloud linear infinite;
}

.cloud:before, .cloud:after {
    content: '';
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.cloud-1 {
    width: 200px;
    height: 60px;
    top: 20%;
    left: 10%;
    animation-duration: 40s;
}

.cloud-2 {
    width: 150px;
    height: 50px;
    top: 40%;
    right: 15%;
    animation-duration: 30s;
    animation-delay: 5s;
}

.cloud-3 {
    width: 180px;
    height: 55px;
    bottom: 30%;
    left: 20%;
    animation-duration: 35s;
    animation-delay: 10s;
}

.cloud-1:before { width: 80px; height: 80px; top: -30px; left: 20px; }
.cloud-1:after { width: 70px; height: 70px; top: -20px; right: 30px; }

@keyframes floatCloud {
    0% { transform: translateX(-100px); }
    100% { transform: translateX(calc(100vw + 100px)); }
}

/* Feature Card */
.feature-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-10px);
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

/* Login Card Animation */
.card {
    border-radius: 20px;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

/* Input Focus Effects */
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
}

/* Button Animation */
.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    border: none;
    position: relative;
    overflow: hidden;
}

.btn-primary:before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-primary:hover:before {
    width: 300px;
    height: 300px;
}

/* Logo Icon Animation */
.logo-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .rain-animation {
        display: none;
    }
    
    .card-body {
        padding: 2rem !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update Live Clock
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        if (document.getElementById('login-clock')) {
            document.getElementById('login-clock').textContent = timeString;
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Toggle Password Visibility
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Form Submission Animation
    const form = document.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');
    const spinner = submitBtn.querySelector('.login-spinner');
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Authenticating...';
    });

    // Fetch Current Weather (Simulated)
    function updateWeather() {
        const rain = Math.floor(Math.random() * 100);
        const temp = Math.floor(Math.random() * 10) + 25;
        
        if (document.getElementById('current-rain')) {
            document.getElementById('current-rain').textContent = rain + ' mm';
        }
        if (document.getElementById('current-temp')) {
            document.getElementById('current-temp').textContent = temp + ' °C';
        }
    }
    
    updateWeather();
    setInterval(updateWeather, 30000); // Update every 30 seconds

    // Add floating animation to raindrops
    const raindrops = document.querySelectorAll('.raindrop');
    raindrops.forEach(drop => {
        drop.style.animationDuration = (Math.random() * 1 + 0.5) + 's';
    });
});
</script>
@endpush
@endsection
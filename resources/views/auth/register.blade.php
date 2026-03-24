<!-- resources/views/auth/register.blade.php -->
@extends('layouts.auth')

@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Left Side - Animasi Cuaca 3D -->
        <div class="col-md-7 d-none d-md-block position-relative overflow-hidden"
             style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
            
            <!-- Canvas untuk Animasi 3D -->
            <canvas id="weatherCanvas" class="position-absolute top-0 start-0" 
                    style="z-index: 1;"></canvas>
            
            <!-- Particle System -->
            <div id="particles-js"></div>
            
            <!-- Weather Elements -->
            <div class="weather-elements">
                <div class="sun"></div>
                <div class="moon"></div>
                <div class="stars">
                    @for($i = 1; $i <= 50; $i++)
                        <div class="star" style="
                            top: {{ rand(0, 100) }}%;
                            left: {{ rand(0, 100) }}%;
                            animation-delay: {{ rand(0, 10) }}s;
                        "></div>
                    @endfor
                </div>
                
                <!-- Floating Clouds -->
                @for($i = 1; $i <= 5; $i++)
                    <div class="floating-cloud" style="
                        top: {{ rand(10, 80) }}%;
                        left: {{ rand(-20, 120) }}%;
                        animation-duration: {{ rand(20, 40) }}s;
                        animation-delay: {{ rand(0, 10) }}s;
                        opacity: {{ rand(3, 8) / 10 }};
                    "></div>
                @endfor
            </div>
            
            <!-- Content Overlay -->
            <div class="position-absolute top-50 start-50 translate-middle text-white p-5" 
                 style="z-index: 10; width: 80%;">
                <div class="animate__animated animate__fadeInLeft">
                    <h1 class="display-3 fw-bold mb-4">
                        <i class="fas fa-cloud-moon-rain me-3"></i>
                        Join SkyCast Intelligence
                    </h1>
                    <p class="lead mb-4 opacity-75">
                        Create your account to access advanced weather prediction features
                        using <span class="fw-bold">KNN Algorithm</span> and 
                        <span class="fw-bold">BMKG Data</span>
                    </p>
                    
                    <!-- Benefits List -->
                    <div class="benefits mt-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="benefit-icon me-3">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Real-time Weather Prediction</h5>
                                        <small class="opacity-75">Get accurate rainfall predictions for Bandar Lampung</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="benefit-icon me-3">
                                        <i class="fas fa-map"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Interactive Maps</h5>
                                        <small class="opacity-75">Zoomable satellite maps with kecamatan markers</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <div class="benefit-icon me-3">
                                        <i class="fas fa-chart-bar"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Advanced Analytics</h5>
                                        <small class="opacity-75">Export prediction data to Excel for analysis</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Live Data -->
            <div class="position-absolute bottom-0 end-0 p-4 text-white" style="z-index: 10;">
                <div class="weather-stats">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-card p-3 rounded-3">
                                <i class="fas fa-tint fa-2x mb-2"></i>
                                <div class="h4 mb-0" id="register-rain">-- mm</div>
                                <small>Current Rain</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card p-3 rounded-3">
                                <i class="fas fa-thermometer-half fa-2x mb-2"></i>
                                <div class="h4 mb-0" id="register-temp">-- °C</div>
                                <small>Temperature</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Register Form -->
        <div class="col-md-5 d-flex align-items-center">
            <div class="container py-5 px-4">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!-- Logo Mobile -->
                        <div class="text-center d-md-none mb-5">
                            <div class="logo-icon-register animate__animated animate__pulse">
                                <i class="fas fa-user-plus fa-3x text-primary"></i>
                            </div>
                            <h2 class="mt-3 fw-bold">Create Account</h2>
                        </div>
                        
                        <!-- Register Card -->
                        <div class="card border-0 shadow-lg animate__animated animate__fadeInRight">
                            <div class="card-body p-5">
                                <h2 class="text-center mb-4 fw-bold">
                                    <i class="fas fa-user-plus me-2"></i>
                                    Create New Account
                                </h2>
                                
                                @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Please check the form for errors.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endif
                                
                                <form method="POST" action="{{ route('register') }}" id="registerForm">
                                    @csrf
                                    
                                    <!-- Name Input -->
                                    <div class="mb-4">
                                        <label for="name" class="form-label fw-semibold">
                                            <i class="fas fa-user me-2"></i>Full Name
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-id-card text-primary"></i>
                                            </span>
                                            <input id="name" type="text" 
                                                   class="form-control border-start-0 @error('name') is-invalid @enderror" 
                                                   name="name" 
                                                   value="{{ old('name') }}" 
                                                   required 
                                                   autocomplete="name" 
                                                   autofocus
                                                   placeholder="Enter your full name">
                                        </div>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                    <!-- Email Input -->
                                    <div class="mb-4">
                                        <label for="email" class="form-label fw-semibold">
                                            <i class="fas fa-envelope me-2"></i>Email Address
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-at text-primary"></i>
                                            </span>
                                            <input id="email" type="email" 
                                                   class="form-control border-start-0 @error('email') is-invalid @enderror" 
                                                   name="email" 
                                                   value="{{ old('email') }}" 
                                                   required 
                                                   autocomplete="email"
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
                                                   autocomplete="new-password"
                                                   placeholder="Create a strong password">
                                            <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="password-strength mt-2">
                                            <div class="progress" style="height: 5px;">
                                                <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%"></div>
                                            </div>
                                            <small class="text-muted" id="passwordHint">Password strength: None</small>
                                        </div>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                    <!-- Confirm Password -->
                                    <div class="mb-4">
                                        <label for="password-confirm" class="form-label fw-semibold">
                                            <i class="fas fa-lock me-2"></i>Confirm Password
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-key text-primary"></i>
                                            </span>
                                            <input id="password-confirm" type="password" 
                                                   class="form-control border-start-0" 
                                                   name="password_confirmation" 
                                                   required 
                                                   autocomplete="new-password"
                                                   placeholder="Confirm your password">
                                            <button class="btn btn-outline-secondary border-start-0" type="button" id="toggleConfirmPassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="password-match mt-2" id="passwordMatch" style="display: none;">
                                            <small class="text-success"><i class="fas fa-check-circle me-1"></i> Passwords match</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Terms Checkbox -->
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                            <label class="form-check-label" for="terms">
                                                I agree to the 
                                                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#termsModal">
                                                    Terms & Conditions
                                                </a>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold" id="registerBtn">
                                            <i class="fas fa-user-plus me-2"></i> Create Account
                                            <span class="register-spinner ms-2 d-none">
                                                <i class="fas fa-spinner fa-spin"></i>
                                            </span>
                                        </button>
                                    </div>
                                    
                                    <!-- Login Link -->
                                    <div class="text-center pt-3 border-top">
                                        <p class="mb-0">
                                            Already have an account? 
                                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
                                                <i class="fas fa-sign-in-alt me-1"></i> Login Here
                                            </a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Quick Info -->
                            <div class="card-footer bg-transparent text-center py-3">
                                <div class="row g-2">
                                    <div class="col-4">
                                        <small class="text-muted">
                                            <i class="fas fa-shield-alt me-1"></i> Secure
                                        </small>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">
                                            <i class="fas fa-bolt me-1"></i> Fast
                                        </small>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">
                                            <i class="fas fa-cloud me-1"></i> Cloud
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class="text-center mt-4">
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

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-contract me-2"></i> Terms & Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>1. Data Usage</h6>
                <p>Your data will be used only for weather prediction purposes and will be kept confidential.</p>
                
                <h6>2. Service Agreement</h6>
                <p>SkyCast Intelligence provides weather prediction services based on BMKG data and KNN algorithm.</p>
                
                <h6>3. Privacy Policy</h6>
                <p>We respect your privacy and will never share your personal information with third parties.</p>
                
                <h6>4. Service Limitations</h6>
                <p>Weather predictions are probabilistic and should be used as guidance only.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Understand</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Canvas Background */
#weatherCanvas {
    width: 100%;
    height: 100%;
}

/* Particle System */
#particles-js {
    position: absolute;
    width: 100%;
    height: 100%;
    z-index: 2;
}

/* Weather Elements */
.weather-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    z-index: 3;
}

/* Sun & Moon */
.sun, .moon {
    position: absolute;
    border-radius: 50%;
    animation: orbit 40s linear infinite;
}

.sun {
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, #ffd700, #ff8c00);
    box-shadow: 0 0 50px #ff8c00;
    top: 20%;
    right: 20%;
}

.moon {
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, #e6e6e6, #a0a0a0);
    box-shadow: 0 0 30px #a0a0a0;
    bottom: 30%;
    left: 15%;
    animation-delay: -20s;
}

@keyframes orbit {
    0% { transform: rotate(0deg) translateX(150px) rotate(0deg); }
    100% { transform: rotate(360deg) translateX(150px) rotate(-360deg); }
}

/* Stars */
.stars {
    position: absolute;
    width: 100%;
    height: 100%;
}

.star {
    position: absolute;
    width: 2px;
    height: 2px;
    background: white;
    border-radius: 50%;
    animation: twinkle 3s infinite alternate;
}

@keyframes twinkle {
    0%, 100% { opacity: 0.2; }
    50% { opacity: 1; }
}

/* Floating Clouds */
.floating-cloud {
    position: absolute;
    width: 200px;
    height: 60px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50px;
    animation: float linear infinite;
}

.floating-cloud:before, .floating-cloud:after {
    content: '';
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.floating-cloud:before {
    width: 80px;
    height: 80px;
    top: -30px;
    left: 20px;
}

.floating-cloud:after {
    width: 70px;
    height: 70px;
    top: -20px;
    right: 30px;
}

@keyframes float {
    0% { transform: translateX(-200px); }
    100% { transform: translateX(calc(100vw + 200px)); }
}

/* Benefit Icons */
.benefit-icon {
    width: 50px;
    height: 50px;
    background: rgba(59, 130, 246, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #3b82f6;
    font-size: 1.5rem;
}

/* Stat Cards */
.stat-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.2);
}

/* Logo Animation */
.logo-icon-register {
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* Password Strength */
.progress-bar {
    transition: width 0.3s ease;
}

/* Form Input Focus */
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
}

/* Button Glow Effect */
.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    border: none;
    position: relative;
    overflow: hidden;
}

.btn-primary:after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        to right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.1) 50%,
        rgba(255, 255, 255, 0) 100%
    );
    transform: rotate(30deg);
    animation: shine 3s infinite linear;
}

@keyframes shine {
    0% { transform: translateX(-100%) rotate(30deg); }
    100% { transform: translateX(100%) rotate(30deg); }
}

/* Card Hover Effect */
.card {
    border-radius: 20px;
    transition: all 0.3s ease;
    animation: cardGlow 4s infinite alternate;
}

@keyframes cardGlow {
    0% { box-shadow: 0 10px 30px rgba(59, 130, 246, 0.1); }
    100% { box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3); }
}

.card:hover {
    transform: translateY(-10px) scale(1.02);
}

/* Responsive */
@media (max-width: 768px) {
    .weather-elements {
        display: none;
    }
    
    .card-body {
        padding: 2rem !important;
    }
}
</style>
@endpush

@push('scripts')
<!-- Particles.js Library -->
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Particles.js
    if (document.getElementById('particles-js')) {
        particlesJS('particles-js', {
            particles: {
                number: { value: 80, density: { enable: true, value_area: 800 } },
                color: { value: "#ffffff" },
                shape: { type: "circle" },
                opacity: { value: 0.5, random: true },
                size: { value: 3, random: true },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: "#ffffff",
                    opacity: 0.2,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 2,
                    direction: "none",
                    random: true,
                    straight: false,
                    out_mode: "out",
                    bounce: false
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: { enable: true, mode: "repulse" },
                    onclick: { enable: true, mode: "push" }
                }
            }
        });
    }

    // Initialize Canvas
    const canvas = document.getElementById('weatherCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        
        // Set canvas size
        canvas.width = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;
        
        // Rain animation on canvas
        const raindrops = [];
        const rainCount = 100;
        
        // Create raindrops
        for (let i = 0; i < rainCount; i++) {
            raindrops.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                length: Math.random() * 20 + 10,
                speed: Math.random() * 5 + 5,
                opacity: Math.random() * 0.5 + 0.2
            });
        }
        
        // Animation loop
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Draw raindrops
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.6)';
            ctx.lineWidth = 2;
            
            raindrops.forEach(drop => {
                ctx.beginPath();
                ctx.moveTo(drop.x, drop.y);
                ctx.lineTo(drop.x, drop.y + drop.length);
                ctx.stroke();
                
                // Update position
                drop.y += drop.speed;
                
                // Reset if out of screen
                if (drop.y > canvas.height) {
                    drop.y = -drop.length;
                    drop.x = Math.random() * canvas.width;
                }
            });
            
            requestAnimationFrame(animate);
        }
        
        animate();
        
        // Resize canvas on window resize
        window.addEventListener('resize', () => {
            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;
        });
    }

    // Password Visibility Toggle
    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password-confirm');
    
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }
    
    if (toggleConfirmPassword) {
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Password Strength Checker
    password.addEventListener('input', function() {
        const strengthBar = document.getElementById('passwordStrength');
        const strengthHint = document.getElementById('passwordHint');
        const value = this.value;
        let strength = 0;
        
        // Check criteria
        if (value.length >= 8) strength += 25;
        if (/[A-Z]/.test(value)) strength += 25;
        if (/[0-9]/.test(value)) strength += 25;
        if (/[^A-Za-z0-9]/.test(value)) strength += 25;
        
        // Update progress bar
        strengthBar.style.width = strength + '%';
        
        // Update color and hint
        if (strength < 25) {
            strengthBar.className = 'progress-bar bg-danger';
            strengthHint.textContent = 'Password strength: Weak';
        } else if (strength < 50) {
            strengthBar.className = 'progress-bar bg-warning';
            strengthHint.textContent = 'Password strength: Fair';
        } else if (strength < 75) {
            strengthBar.className = 'progress-bar bg-info';
            strengthHint.textContent = 'Password strength: Good';
        } else {
            strengthBar.className = 'progress-bar bg-success';
            strengthHint.textContent = 'Password strength: Strong';
        }
    });

    // Password Match Checker
    confirmPassword.addEventListener('input', function() {
        const matchDiv = document.getElementById('passwordMatch');
        if (this.value === password.value && this.value !== '') {
            matchDiv.style.display = 'block';
        } else {
            matchDiv.style.display = 'none';
        }
    });

    // Form Submission
    const form = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    const spinner = registerBtn.querySelector('.register-spinner');
    
    form.addEventListener('submit', function(e) {
        if (!document.getElementById('terms').checked) {
            e.preventDefault();
            alert('Please agree to the Terms & Conditions');
            return;
        }
        
        registerBtn.disabled = true;
        spinner.classList.remove('d-none');
        registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Creating Account...';
    });

    // Update Weather Stats
    function updateWeatherStats() {
        const rain = Math.floor(Math.random() * 100);
        const temp = Math.floor(Math.random() * 10) + 25;
        
        if (document.getElementById('register-rain')) {
            document.getElementById('register-rain').textContent = rain + ' mm';
        }
        if (document.getElementById('register-temp')) {
            document.getElementById('register-temp').textContent = temp + ' °C';
        }
    }
    
    updateWeatherStats();
    setInterval(updateWeatherStats, 15000);

    // Add floating effect to benefit icons
    const benefitIcons = document.querySelectorAll('.benefit-icon');
    benefitIcons.forEach(icon => {
        icon.style.animation = `float ${Math.random() * 3 + 2}s ease-in-out infinite`;
    });
});
</script>
@endpush
@endsection
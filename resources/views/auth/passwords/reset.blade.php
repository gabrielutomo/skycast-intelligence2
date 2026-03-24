<!-- resources/views/auth/passwords/reset.blade.php -->
@extends('layouts.auth')

@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Left Side -->
        <div class="col-md-6 d-none d-md-block position-relative overflow-hidden" 
             style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
            
            <!-- Content -->
            <div class="position-absolute top-50 start-50 translate-middle text-white p-5">
                <div class="animate__animated animate__fadeInLeft">
                    <h1 class="display-3 fw-bold mb-4">
                        <i class="fas fa-lock me-3"></i>
                        New Password
                    </h1>
                    <p class="lead mb-4 opacity-75">
                        Buat password baru untuk akun SkyCast Intelligence Anda
                    </p>
                    
                    <div class="features mt-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <div class="feature-icon me-3">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div>
                                        <h5>Password Kuat</h5>
                                        <small class="opacity-75">Minimal 8 karakter dengan kombinasi</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <div class="feature-icon me-3">
                                        <i class="fas fa-sync-alt"></i>
                                    </div>
                                    <div>
                                        <h5>Konfirmasi Ulang</h5>
                                        <small class="opacity-75">Pastikan password cocok</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Form -->
        <div class="col-md-6 d-flex align-items-center">
            <div class="container py-5 px-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!-- Logo Mobile -->
                        <div class="text-center d-md-none mb-5">
                            <div class="logo-icon mb-3">
                                <i class="fas fa-lock fa-3x text-primary"></i>
                            </div>
                            <h2 class="fw-bold">Reset Password</h2>
                        </div>
                        
                        <!-- Card -->
                        <div class="card border-0 shadow-lg">
                            <div class="card-body p-5">
                                <h2 class="text-center mb-4 fw-bold">
                                    <i class="fas fa-lock me-2"></i>
                                    Set New Password
                                </h2>
                                
                                <form method="POST" action="{{ route('password.update') }}">
                                    @csrf
                                    
                                    <input type="hidden" name="token" value="{{ $token }}">
                                    
                                    <div class="mb-4">
                                        <label for="email" class="form-label fw-semibold">
                                            <i class="fas fa-envelope me-2"></i>Email Address
                                        </label>
                                        <input id="email" type="email" 
                                               class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                               name="email" 
                                               value="{{ $email ?? old('email') }}" 
                                               required 
                                               autocomplete="email" 
                                               autofocus
                                               readonly>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="password" class="form-label fw-semibold">
                                            <i class="fas fa-key me-2"></i>New Password
                                        </label>
                                        <div class="input-group">
                                            <input id="password" type="password" 
                                                   class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                                   name="password" 
                                                   required 
                                                   autocomplete="new-password"
                                                   placeholder="Enter new password">
                                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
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
                                    
                                    <div class="mb-4">
                                        <label for="password-confirm" class="form-label fw-semibold">
                                            <i class="fas fa-key me-2"></i>Confirm Password
                                        </label>
                                        <div class="input-group">
                                            <input id="password-confirm" type="password" 
                                                   class="form-control form-control-lg" 
                                                   name="password_confirmation" 
                                                   required 
                                                   autocomplete="new-password"
                                                   placeholder="Confirm new password">
                                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="password-match mt-2" id="passwordMatch" style="display: none;">
                                            <small class="text-success"><i class="fas fa-check-circle me-1"></i> Passwords match</small>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                                            <i class="fas fa-save me-2"></i> Reset Password
                                        </button>
                                    </div>
                                    
                                    <div class="text-center pt-3 border-top">
                                        <p class="mb-0">
                                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
                                                <i class="fas fa-arrow-left me-1"></i> Back to Login
                                            </a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle Password Visibility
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
});
</script>
@endpush
@endsection
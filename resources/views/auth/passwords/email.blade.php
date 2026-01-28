<!-- resources/views/auth/passwords/email.blade.php -->
@extends('layouts.auth')

@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Left Side -->
        <div class="col-md-6 d-none d-md-block position-relative overflow-hidden" 
             style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
            
            <!-- Weather Animation -->
            <div class="position-absolute top-50 start-50 translate-middle text-white p-5">
                <div class="animate__animated animate__fadeInLeft">
                    <h1 class="display-3 fw-bold mb-4">
                        <i class="fas fa-key me-3"></i>
                        Reset Password
                    </h1>
                    <p class="lead mb-4 opacity-75">
                        Masukkan email Anda untuk menerima tautan reset password
                    </p>
                    
                    <div class="features mt-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <div class="feature-icon me-3">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div>
                                        <h5>Keamanan Terjamin</h5>
                                        <small class="opacity-75">Link reset akan dikirim ke email Anda</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <div class="feature-icon me-3">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <h5>Link Kedaluwarsa</h5>
                                        <small class="opacity-75">Link valid selama 60 menit</small>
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
                                <i class="fas fa-key fa-3x text-primary"></i>
                            </div>
                            <h2 class="fw-bold">Reset Password</h2>
                        </div>
                        
                        <!-- Card -->
                        <div class="card border-0 shadow-lg">
                            <div class="card-body p-5">
                                <h2 class="text-center mb-4 fw-bold">
                                    <i class="fas fa-key me-2"></i>
                                    Reset Password
                                </h2>
                                
                                @if (session('status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endif
                                
                                <form method="POST" action="{{ route('password.email') }}">
                                    @csrf
                                    
                                    <div class="mb-4">
                                        <label for="email" class="form-label fw-semibold">
                                            <i class="fas fa-envelope me-2"></i>Email Address
                                        </label>
                                        <input id="email" type="email" 
                                               class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                               name="email" 
                                               value="{{ old('email') }}" 
                                               required 
                                               autocomplete="email" 
                                               autofocus
                                               placeholder="Enter your email address">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                                            <i class="fas fa-paper-plane me-2"></i> Send Reset Link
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
                        
                        <!-- Copyright -->
                        <div class="text-center mt-4">
                            <p class="text-muted small">
                                <i class="fas fa-user me-1"></i> Gabriel Adetya Utomo
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.feature-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.logo-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
</style>
@endsection
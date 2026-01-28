{{-- resources/views/map/index.blade.php --}}
@extends('layouts.app')

@section('page_title', 'Peta Live Bandar Lampung')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-map me-2"></i> Peta Live Curah Hujan Bandar Lampung
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Halaman peta sedang dalam pengembangan. Fitur lengkap akan segera hadir.
                    </div>
                    
                    <div class="text-center py-5">
                        <i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Peta Live</h4>
                        <p class="text-muted">Fitur peta interaktif akan ditampilkan di sini</p>
                        
                        <div class="mt-4">
                            <a href="{{ route('home') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
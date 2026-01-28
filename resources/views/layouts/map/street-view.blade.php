{{-- resources/views/layouts/map/street-view.blade.php --}}
@extends('layouts.app')

@section('page_title', 'Street View')
@section('page_icon', 'fa-street-view')

@section('styles')
<style>
    #streetView {
        height: 600px;
        width: 100%;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .street-controls {
        position: absolute;
        bottom: 20px;
        left: 20px;
        z-index: 1000;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="weather-card p-4">
            <h4 class="fw-bold mb-3">
                <i class="fas fa-street-view me-2"></i>
                Street View Bandar Lampung
            </h4>
            <p class="text-muted">
                Latitude: {{ $latitude }}, Longitude: {{ $longitude }}
            </p>
            
            <div id="streetView"></div>
            
            <div class="mt-3">
                <a href="{{ route('map.index') }}" class="btn btn-skycast">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Peta
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function initializeStreetView() {
        const panorama = new google.maps.StreetViewPanorama(
            document.getElementById('streetView'),
            {
                position: { lat: {{ $latitude }}, lng: {{ $longitude }} },
                pov: { heading: 165, pitch: 0 },
                zoom: 1,
                addressControl: false,
                showRoadLabels: false,
                zoomControl: true,
                fullscreenControl: true
            }
        );
    }
    
    // Load Google Maps API
    function loadGoogleMaps() {
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initializeStreetView`;
        script.async = true;
        script.defer = true;
        document.head.appendChild(script);
    }
    
    document.addEventListener('DOMContentLoaded', loadGoogleMaps);
</script>
@endsection
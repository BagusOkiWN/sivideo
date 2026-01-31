@extends('customer.layouts.master')

@section('title', 'Sivideo')
@section('page-title', 'Available Videos')

@section('content')
<section class="content">
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-warning">{{ session('error') }}</div>
        @endif

        <div class="row">
            @forelse($videos as $video)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        
                        <div class="position-relative bg-black" style="aspect-ratio: 16/9; overflow: hidden; border-radius: 4px 4px 0 0;">
                            <video width="100%" preload="metadata" style="height: 100%; object-fit: cover; opacity: 0.9;">
                                <source src="{{ asset('storage/' . $video->video_path) }}#t=0.5" type="video/mp4">
                            </video>

                            <!-- Overlay Lock -->
                            <div class="video-lock-overlay">
                                <div class="text-center text-white">
                                    <i class="fas fa-lock fa-2x mb-2"></i>
                                    <p class="small m-0 font-weight-bold">Locked</p>
                                </div>
                            </div>

                            <!-- Badge Status -->
                            <span class="badge badge-warning position-absolute" 
                                    style="top: 10px; right: 10px;">
                                Locked
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body py-3">
                            <h6 class="font-weight-bold text-dark mb-3">{{ $video->title }}</h6>
                            
                            <div class="mb-3">
                                <p class="text-muted small mb-0">{{ Str::limit($video->description, 100) }}</p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-lock"></i> Akses Terkunci
                                </small>
                                <small class="font-weight-bold text-warning">
                                    Request Access
                                </small>
                            </div>
                        </div>
                        
                        <!-- Card Footer -->
                        <div class="card-footer bg-white border-top-0 pt-0">
                            <form method="POST" action="{{ route('request-video', $video->video_id) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-key"></i> Request Access
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-video-slash fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada video yang tersedia saat ini.</p>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-home"></i> Kembali ke Dashboard
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</section>

@push('styles')
<style>
    .progress-xxs { 
        height: 4px; 
        border-radius: 10px; 
        background-color: #e9ecef;
    }
    .card { 
        transition: transform 0.2s ease, box-shadow 0.2s ease; 
    }
    .card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
    }
    .bg-black { 
        background-color: #000; 
    }
    video {
        pointer-events: none;
    }
    
    .video-lock-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: not-allowed;
    }

    .video-lock-overlay i {
        opacity: 0.9;
    }
</style>
@endpush
@endsection
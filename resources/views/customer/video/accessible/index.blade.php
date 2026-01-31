@extends('customer.layouts.master')

@section('title', 'Sivideo')
@section('page-title', 'My Accessible Videos')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            @forelse($videos as $video)
                @php
                    $permission = $video->videoPermissions->where('user_id', auth()->user()->user_id)->first();

                    $now = now();
                    $start = \Carbon\Carbon::parse($permission->start_time);
                    $end = \Carbon\Carbon::parse($permission->end_time);

                    $isActive = $start <= $now && $end >= $now;

                    $total_minutes = $start->diffInMinutes($end);
                    $remaining_minutes = $isActive 
                        ? round($now->diffInMinutes($end, false))
                        : 0;

                    $percent = $isActive && $total_minutes > 0
                        ? ($remaining_minutes / $total_minutes) * 100
                        : 0;
                    
                    $is_urgent = $remaining_minutes <= 60 && $remaining_minutes > 0;
                @endphp

                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        
                        <div class="position-relative bg-black" style="aspect-ratio: 16/9; overflow: hidden; border-radius: 4px 4px 0 0;">
                            <video width="100%" preload="metadata" style="height: 100%; object-fit: cover; opacity: 0.9;">
                                <source src="{{ asset('storage/' . $video->video_path) }}#t=0.5" type="video/mp4">
                            </video>

                            <!-- Badge Status -->
                            <span class="badge badge-{{ $isActive ? 'success' : 'secondary' }} position-absolute" 
                                    style="top: 10px; right: 10px;">
                                {{ $isActive ? 'Active' : 'Expired' }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body py-3">
                            <h6 class="font-weight-bold text-dark mb-3">{{ $video->title }}</h6>
                            
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted font-weight-bold">Sisa Waktu Akses</small>

                                    <small class="text-{{ $isActive ? ($is_urgent ? 'danger' : 'primary') : 'muted' }} font-weight-bold">
                                        @if($isActive)
                                            @if($remaining_minutes >= 60)
                                                {{ floor($remaining_minutes / 60) }} Jam {{ $remaining_minutes % 60 }} Menit
                                            @else
                                                {{ $remaining_minutes }} Menit
                                            @endif
                                        @else
                                            Akses Berakhir
                                        @endif
                                    </small>
                                </div>
                                
                                <div class="progress progress-xxs">
                                    <div class="progress-bar bg-{{ $is_urgent ? 'danger' : ($isActive ? 'primary' : 'secondary') }}" 
                                         style="width: {{ $percent }}%"></div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="far fa-clock"></i> Berakhir pada:
                                </small>
                                <small class="font-weight-bold">
                                    {{ $end->format('d M Y, H:i') }}
                                </small>
                            </div>
                        </div>
                        
                        <!-- Card Footer -->
                        <div class="card-footer bg-white border-top-0 pt-0">
                            @if($isActive)
                                <a href="{{ route('watch-video', $video->video_id) }}"
                                   class="btn btn-primary btn-block">
                                    <i class="fas fa-play"></i> Tonton Sekarang
                                </a>
                            @else
                                <form method="POST" action="{{ route('request-video', $video->video_id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-warning btn-block">
                                        <i class="fas fa-clock"></i> Minta Akses Lagi
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-video-slash fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada video yang dapat diakses saat ini.</p>
                    <a href="{{ route('customer-dashboard') }}" class="btn btn-primary mt-3">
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
</style>
@endpush
@endsection
@extends('customer.layouts.master')

@section('title', 'Watching: ' . $video->title)
@section('page-title', 'Watching '. $video->title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-9">
            <div class="card bg-black shadow-lg border-0 mb-4">
                <div class="card-body p-0">
                    <div class="embed-responsive embed-responsive-16by9">
                        <video id="my-video" class="embed-responsive-item" controls autoplay controlsList="nodownload">
                            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>Deskripsi Video</h5>
                    <p class="text-muted">{{ $video->description ?? 'Tidak ada deskripsi untuk video ini.' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h6 class="mb-0 font-weight-bold">Informasi Akses</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted small">Status:</span>
                            <span class="badge badge-success">Active</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted small">Berakhir Pada:</span>
                            <span class="small font-weight-bold">{{ \Carbon\Carbon::parse($permission->end_time)->format('H:i, d M Y') }}</span>
                        </li>
                    </ul>
                    <hr>
                    <a href="{{ route('customer-accessible-videos') }}" class="btn btn-outline-secondary btn-block btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali ke Koleksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .bg-black { background-color: #000; }
    .embed-responsive-item { outline: none; }
</style>
@endpush

@endsection
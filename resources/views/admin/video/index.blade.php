@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'Video Management')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            
            @if(session('success'))
                <div class="alert alert-success mx-3">{{ session('success') }}</div>
            @endif

            <div class="card mx-3">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title">Daftar Video</h3>
                    <a href="{{ route('create-video') }}" class="btn btn-primary ml-auto">Tambah Video</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Judul Video</th>
                                <th>Deskripsi</th>
                                <th>File Path</th>
                                <th style="width: 150px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($videos as $video)
                            <tr>
                                <td>{{ ($videos->currentPage() - 1) * $videos->perPage() + $loop->iteration }}</td>
                                <td>{{ $video->title }}</td>
                                <td>{{ Str::limit($video->description, 50) }}</td> {{-- Membatasi teks deskripsi --}}
                                <td>
                                    <small class="text-muted">{{ $video->video_path }}</small>
                                    <br>
                                    <a href="{{ asset('storage/' . $video->video_path) }}" target="_blank" class="btn btn-xs btn-info">Preview</a>
                                </td>
                                <td>
                                    <a href="{{ route('edit-video', $video->video_id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('delete-video', $video->video_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus video ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada video yang diunggah.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer d-flex justify-content-center">
                    {{ $videos->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
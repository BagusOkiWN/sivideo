@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'Edit Video')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-warning mx-3">
            <div class="card-header">
                <h3 class="card-title">Edit Video: {{ $video->title }}</h3>
            </div>
            
            <form action="{{ route('update-video', $video->video_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">Judul Video</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                               id="title" value="{{ old('title', $video->title) }}" required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea name="description" class="form-control" id="description" rows="3">{{ old('description', $video->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="video">Update File Video (Opsional)</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="video" class="custom-file-input @error('video') is-invalid @enderror" 
                                       id="video" accept="video/*">
                                <label class="custom-file-label" for="video">Pilih file baru jika ingin mengganti...</label>
                            </div>
                        </div>
                    
                        <div class="mt-2 text-sm text-muted">
                            <i class="fas fa-file-video"></i> File saat ini: <strong>{{ $video->video_path }}</strong>
                        </div>
                        @error('video')
                            <span class="text-danger text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update Data Video</button>
                    <a href="{{ route('index-video') }}" class="btn btn-default float-right">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.querySelector('.custom-file-input').addEventListener('change',function(e){
        var fileName = document.getElementById("video").files[0].name;
        var nextSibling = e.target.nextElementSibling
        nextSibling.innerText = fileName
    })
</script>
@endpush
@endsection
@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'Tambah Video')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-primary mx-3">
            <div class="card-header">
                <h3 class="card-title">Upload Video Baru</h3>
            </div>
            
            <form action="{{ route('store-video') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="card-body">
                    {{-- Input Judul Video --}}
                    <div class="form-group">
                        <label for="title">Judul Video</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                               id="title" placeholder="Masukkan Judul Video" value="{{ old('title') }}" required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Input Deskripsi (Opsional berdasarkan controller Anda) --}}
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea name="description" class="form-control" id="description" rows="3" 
                                  placeholder="Masukkan Deskripsi Video">{{ old('description') }}</textarea>
                    </div>

                    {{-- Input File Video --}}
                    <div class="form-group">
                        <label for="video">File Video</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="video" class="custom-file-input @error('video') is-invalid @enderror" 
                                       id="video" accept="video/mp4,video/x-m4v,video/*" required>
                                <label class="custom-file-label" for="video">Pilih file (MP4, MOV, AVI)</label>
                            </div>
                        </div>
                        <small class="text-muted">*Maksimal ukuran file: 50MB</small>
                        @error('video')
                            <span class="text-danger text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Mulai Upload</button>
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
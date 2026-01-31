@extends('customer.layouts.master') {{-- Sesuaikan layout ke customer --}}

@section('title', 'Sivideo')
@section('page-title', 'My Requests')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            
            @if(session('success'))
                <div class="alert alert-success mx-3">{{ session('success') }}</div>
            @endif

            <div class="alert alert-info mx-3">
                <i class="icon fas fa-info"></i> Kamu memiliki {{ $requests->count() }} total riwayat permintaan akses video.
            </div>

            <div class="card mx-3">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title">Riwayat Permintaan Saya</h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Judul Video</th>
                                <th>Tanggal Request</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $request)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $request->video->title ?? 'Video Tidak Tersedia' }}</strong>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($request->requested_at)->format('d M Y, H:i') }}</td>
                                <td class="text-center">
                                    @if($request->status == 'pending')
                                        <span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>
                                    @elseif($request->status == 'approved')
                                        <span class="badge badge-success"><i class="fas fa-check"></i> Approved</span>
                                    @else
                                        <span class="badge badge-danger"><i class="fas fa-times"></i> Rejected</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <p class="text-muted">Kamu belum pernah melakukan permintaan akses video.</p>
                                    <a href="{{ route('customer-video-list') }}" class="btn btn-primary btn-sm">Cari Video</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer d-flex justify-content-center">
                    {{-- $requests->links() --}}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
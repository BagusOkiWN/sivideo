@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'Video Approval Request')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            
            @if(session('success'))
                <div class="alert alert-success mx-3">{{ session('success') }}</div>
            @endif

            <div class="alert alert-info mx-3">
                <i class="icon fas fa-info"></i> Terdapat {{ $requests->where('status', 'pending')->count() }} permintaan video baru yang perlu diperiksa.
            </div>

            <div class="card mx-3">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title">Video Request List (Approval)</h3>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Customer Name</th>
                                <th>Video Title</th>
                                <th>Requested At</th>
                                <th>Status</th>
                                <th style="width: 200px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $request)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $request->user->name ?? 'Unknown User' }}</strong></td>
                                <td>{{ $request->video->title ?? 'No Title' }}</td>
                                <td>{{ $request->requested_at }}</td>
                                <td>
                                    @if($request->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($request->status == 'approved')
                                        <span class="badge badge-success">Approved</span>
                                    @else
                                        <span class="badge badge-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    @if($request->status == 'pending')
                                        <div class="d-flex flex-column" style="gap: 5px;">
                                            <form action="{{ route('approve-video-request', $request->video_request_id) }}" method="POST" class="border p-2 rounded bg-light">
                                                @csrf
                                                <div class="input-group input-group-sm mb-2">
                                                    <input type="number" name="duration" class="form-control" placeholder="Durasi (detik)" required>
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-success btn-sm">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>

                                            <form action="{{ route('reject-video-request', $request->video_request_id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak video ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm btn-block">
                                                    <i class="fas fa-times"></i> Reject Request
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="text-center">
                                            @if($request->status == 'approved')
                                                <span class="text-success small font-weight-bold"><i class="fas fa-check-circle"></i> Video Approved</span>
                                            @else
                                                <span class="text-danger small font-weight-bold"><i class="fas fa-times-circle"></i> Video Rejected</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data permintaan video.</td>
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
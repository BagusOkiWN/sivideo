@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'User Management')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">

            @if(session('success'))
                <div class="alert alert-success mx-3">{{ session('success') }}</div>
            @endif

            <div class="card mx-3">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title">Daftar User</h3>
                    <a href="{{ route('create-user') }}" class="btn btn-primary ml-auto">Tambah User</a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th style="width: 150px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                {{-- Menghitung nomor urut agar tetap berlanjut di tiap halaman --}}
                                <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->name ?? 'No Role' }}</td> {{-- Asumsi relasi di model bernama 'role' --}}
                                <td>
                                    <a href="{{ route('edit-user', $user->user_id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('delete-user', $user->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Data User Kosong</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer d-flex justify-content-center">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

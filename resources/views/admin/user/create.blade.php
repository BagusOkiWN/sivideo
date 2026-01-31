@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'Tambah User')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-primary mx-3">
            <div class="card-header">
                <h3 class="card-title">Tambah User</h3>
            </div>
            
            <form action="{{ route('store-user') }}" method="POST">
                @csrf
                
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Enter Full Name" value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Enter Password" required>
                    </div>

                    <div class="form-group">
                        <label for="role_id">Role</label>
                        <select class="form-control" name="role_id" id="role_id" required>
                            <option value="">-- Select Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->role_id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save User</button>
                    <a href="{{ route('index-user') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
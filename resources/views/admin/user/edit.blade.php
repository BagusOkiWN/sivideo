@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'Edit User')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-primary mx-3">
            <div class="card-header">
                <h3 class="card-title">Edit User</h3>
            </div>
            
            <form action="{{ route('update-user', $user->user_id) }}" method="POST">
                @csrf
                @method('PUT') 

                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" class="form-control" id="name" 
                            value="{{ old('name', $user->name) }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" name="email" class="form-control" id="email" 
                            value="{{ old('email', $user->email) }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control" id="password">
                        <small class="text-muted">*Leave blank if you don't want to change password</small>
                    </div>

                    <div class="form-group">
                        <label for="role_id">Role</label>
                        <select class="form-control" name="role_id" id="role_id">
                            <option value="">-- Select Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->role_id }}" {{ $user->role_id == $role->role_id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update User</button>
                    <a href="{{ route('index-user') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

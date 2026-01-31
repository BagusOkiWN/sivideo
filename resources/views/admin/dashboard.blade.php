@extends('admin.layouts.master')

@section('title', 'Admin Sivideo')
@section('page-title', 'Dashboard Admin')

@section('content')
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $totalUsers }}</h3>
            <p>User</p>
          </div>
          <div class="icon">
            <i class="fas fa-user"></i>
          </div>
          <a href="{{ route('index-user') }}" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      
      <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $totalVideos }}</h3>
            <p>Video</p>
          </div>
          <div class="icon">
            <i class="fas fa-video"></i>
          </div>
          <a href="{{ route('index-video') }}" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      
      <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $totalRequests }}</h3>
            <p>Video Request</p>
          </div>
          <div class="icon">
            <i class="fas fa-inbox"></i>
          </div>
          <a href="{{ route('index-video-request') }}" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      </div>
    </div>
  </section>
@endsection

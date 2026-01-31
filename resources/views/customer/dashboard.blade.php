@extends('customer.layouts.master')

@section('title', 'Sivideo')
@section('page-title', 'Dashboard Customer')

@section('content')
<section class="content">
  <div class="container-fluid">
    <div class="row">
      
      <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $availableVideos }}</h3>
            <p>Available Videos</p>
          </div>
          <div class="icon">
            <i class="fas fa-film"></i>
          </div>
          <a href="{{ route('customer-video-list') }}" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      
      <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $myRequests }}</h3>
            <p>My Request</p>
          </div>
          <div class="icon">
            <i class="fas fa-paper-plane"></i>
          </div>
          <a href="{{ route('customer-request-list') }}" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      
      <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $accessibleVideos }}</h3>
            <p>My Accessible Videos</p>
          </div>
          <div class="icon">
            <i class="fas fa-unlock-alt"></i>
          </div>
          <a href="{{ route('customer-accessible-videos') }}" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>
@endsection
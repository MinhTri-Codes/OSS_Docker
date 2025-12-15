@extends('layouts.master')
@section('content')
<div class="container my-5">
    <h1 class="text-center mb-5">Tất Cả Các Chuyến Đi</h1>
    <div class="row g-4">
        @foreach($tours as $tour)
        <div class="col-md-4">
            <div class="card h-100 shadow-hover">
                <img src="https://placehold.co/600x400?text=Travel" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">{{ $tour->name }}</h5>
                    <p class="small text-muted"><i class="bi bi-clock"></i> {{ $tour->duration_days }} Days</p>
                    <p class="card-text">{{ Str::limit($tour->description, 80) }}</p>
                    <a href="{{ route('tours.detail', $tour->id) }}" class="btn btn-primary w-100">Đặt giá ${{ $tour->price }}</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $tours->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
@extends('layouts.master')

@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Thư Viện Ảnh</h1>
        <p class="text-muted">Khoảnh khắc đáng nhớ của khách hàng trên khắp thế giới</p>
    </div>

    <div class="row g-3">
        @for($i = 1; $i <= 9; $i++)
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 text-white overflow-hidden shadow">
                <img src="https://picsum.photos/seed/travel{{ $i }}/800/600" class="card-img" alt="Gallery Image" style="transition: transform 0.3s ease;">
                <div class="card-img-overlay d-flex align-items-end" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                    <h5 class="card-title">Điểm đến #{{ $i }}</h5>
                </div>
            </div>
        </div>
        @endfor
    </div>
</div>

<style>
    /* Hiệu ứng zoom nhẹ khi di chuột vào ảnh */
    .card-img:hover { transform: scale(1.05); }
</style>
@endsection
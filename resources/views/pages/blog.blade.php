@extends('layouts.master')
@section('content')
<div class="container my-5">
    <h1 class="text-center mb-4">Blog Du Lịch</h1>
    <div class="row">
        @for($i=1; $i<=3; $i++)
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Bài viết số {{ $i }}</h5>
                    <p>Kinh nghiệm du lịch bụi giá rẻ...</p>
                    <a href="#" class="text-primary">Đọc thêm</a>
                </div>
            </div>
        </div>
        @endfor
    </div>
</div>
@endsection
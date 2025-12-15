@extends('layouts.master')
@section('content')
<div class="container my-5" style="max-width: 600px;">
    <h1 class="text-center">Liên Hệ</h1>
    <form class="mt-4">
        <div class="mb-3"><label>Tên của bạn</label><input type="text" class="form-control"></div>
        <div class="mb-3"><label>Email</label><input type="email" class="form-control"></div>
        <div class="mb-3"><label>Tin nhắn</label><textarea class="form-control" rows="5"></textarea></div>
        <button class="btn btn-primary w-100">Gửi Tin Nhắn</button>
    </form>
</div>
@endsection
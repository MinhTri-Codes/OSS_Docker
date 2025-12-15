@extends('layouts.master')

@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Bảng Giá Dịch Vụ Tư Vấn</h1>
        <p class="lead text-muted">Chọn gói dịch vụ phù hợp với nhu cầu du lịch tự túc của bạn</p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 mb-3 text-center">
        <div class="col">
            <div class="card mb-4 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Cơ Bản</h4>
                </div>
                <div class="card-body">
                    <h1 class="card-title pricing-card-title">$19<small class="text-muted fw-light">/lần</small></h1>
                    <ul class="list-unstyled mt-3 mb-4">
                        <li>✔️ Tư vấn điểm đến</li>
                        <li>✔️ Hỗ trợ đặt vé máy bay</li>
                        <li>✔️ Gợi ý khách sạn</li>
                        <li class="text-muted text-decoration-line-through">Lên lịch trình chi tiết</li>
                        <li class="text-muted text-decoration-line-through">Hỗ trợ khẩn cấp 24/7</li>
                    </ul>
                    <button type="button" class="w-100 btn btn-lg btn-outline-primary">Chọn Gói Này</button>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card mb-4 rounded-3 shadow border-primary">
                <div class="card-header py-3 text-white bg-primary border-primary">
                    <h4 class="my-0 fw-normal">Phổ Thông</h4>
                </div>
                <div class="card-body">
                    <h1 class="card-title pricing-card-title">$49<small class="text-muted fw-light">/lần</small></h1>
                    <ul class="list-unstyled mt-3 mb-4">
                        <li>✔️ Tư vấn điểm đến</li>
                        <li>✔️ Hỗ trợ đặt vé & Khách sạn</li>
                        <li>✔️ <strong>Lên lịch trình chi tiết</strong></li>
                        <li>✔️ Hỗ trợ Visa cơ bản</li>
                        <li class="text-muted text-decoration-line-through">Hỗ trợ khẩn cấp 24/7</li>
                    </ul>
                    <button type="button" class="w-100 btn btn-lg btn-primary">Phổ Biến Nhất</button>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card mb-4 rounded-3 shadow-sm">
                <div class="card-header py-3">
                    <h4 class="my-0 fw-normal">Cao Cấp (VIP)</h4>
                </div>
                <div class="card-body">
                    <h1 class="card-title pricing-card-title">$99<small class="text-muted fw-light">/lần</small></h1>
                    <ul class="list-unstyled mt-3 mb-4">
                        <li>✔️ Tất cả quyền lợi gói Phổ Thông</li>
                        <li>✔️ Đặt nhà hàng & Xe đưa đón</li>
                        <li>✔️ Bảo hiểm du lịch VIP</li>
                        <li>✔️ <strong>Hỗ trợ khẩn cấp 24/7</strong></li>
                        <li>✔️ Hoàn tiền nếu không hài lòng</li>
                    </ul>
                    <button type="button" class="w-100 btn btn-lg btn-outline-primary">Liên Hệ Ngay</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
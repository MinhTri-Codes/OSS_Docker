@extends('layouts.master')

@section('content')
<div class="position-relative" style="height: 400px;">
    <img src="{{ $tour->image }}" class="w-100 h-100 object-fit-cover" style="filter: brightness(0.7);">
    <div class="position-absolute bottom-0 start-0 w-100 p-5 bg-gradient-to-t text-white">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Tour Hot</span>
            <h1 class="display-4 fw-bold">{{ $tour->name }}</h1>
            <div class="d-flex gap-4 fs-5 mt-2">
                <span><i class="bi bi-clock"></i> {{ $tour->duration_days }} Ngày {{ $tour->duration_days - 1 }} Đêm</span>
                <span><i class="bi bi-geo-alt"></i> Khởi hành từ TP.HCM</span>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="mb-5">
                <h3 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Điểm Nhấn Hành Trình</h3>
                <p class="lead text-secondary">{{ $tour->description }}</p>
                <div class="row g-3 mt-3">
                    <div class="col-md-6"><div class="alert alert-light border"><i class="bi bi-check-circle-fill text-success me-2"></i> Vé máy bay khứ hồi</div></div>
                    <div class="col-md-6"><div class="alert alert-light border"><i class="bi bi-check-circle-fill text-success me-2"></i> Khách sạn 4-5 sao</div></div>
                    <div class="col-md-6"><div class="alert alert-light border"><i class="bi bi-check-circle-fill text-success me-2"></i> Ăn uống trọn gói</div></div>
                    <div class="col-md-6"><div class="alert alert-light border"><i class="bi bi-check-circle-fill text-success me-2"></i> Bảo hiểm du lịch VIP</div></div>
                </div>
            </div>

            <div class="mb-5">
                <h3 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Lịch Trình Chi Tiết</h3>
                <div class="accordion" id="itineraryAccordion">
                    @for($i = 1; $i <= $tour->duration_days; $i++)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $i == 1 ? '' : 'collapsed' }} fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#day{{ $i }}">
                                Ngày {{ $i }}: Khám phá địa điểm bí ẩn #{{ $i }}
                            </button>
                        </h2>
                        <div id="day{{ $i }}" class="accordion-collapse collapse {{ $i == 1 ? 'show' : '' }}" data-bs-parent="#itineraryAccordion">
                            <div class="accordion-body text-secondary">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><strong>08:00:</strong> Ăn sáng tại khách sạn.</li>
                                    <li class="mb-2"><strong>09:30:</strong> Tham quan danh lam thắng cảnh nổi tiếng. Chụp ảnh check-in sống ảo.</li>
                                    <li class="mb-2"><strong>12:00:</strong> Ăn trưa tại nhà hàng địa phương.</li>
                                    <li class="mb-2"><strong>15:00:</strong> Tự do mua sắm và khám phá văn hóa.</li>
                                    <li><strong>19:00:</strong> Ăn tối và nghỉ ngơi.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>

            <div class="mb-5">
                <h3 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Hình Ảnh Thực Tế</h3>
                <div class="row g-2">
                    <div class="col-4"><img src="https://source.unsplash.com/random/400x300/?hotel" class="img-fluid rounded"></div>
                    <div class="col-4"><img src="https://source.unsplash.com/random/400x300/?food" class="img-fluid rounded"></div>
                    <div class="col-4"><img src="https://source.unsplash.com/random/400x300/?people" class="img-fluid rounded"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow border-0 sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-center mb-4">Đặt Tour Ngay</h4>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary text-decoration-line-through">${{ $tour->price * 1.2 }}</span>
                        <h2 class="text-primary fw-bold mb-0">${{ $tour->price }}</h2>
                    </div>
                    <hr>
                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ngày khởi hành</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Số lượng khách</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" class="form-control" placeholder="Người lớn" min="1" value="1">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control" placeholder="Trẻ em" min="0" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ tên</label>
                            <input type="text" class="form-control" placeholder="Nhập họ tên...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" class="form-control" placeholder="0909...">
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-primary btn-lg fw-bold">Yêu Cầu Đặt Chỗ</button>
                            <button class="btn btn-outline-secondary"><i class="bi bi-chat-dots"></i> Tư vấn miễn phí</button>
                        </div>
                        <p class="text-center small text-muted mt-3 mb-0"><i class="bi bi-shield-lock"></i> Thông tin của bạn được bảo mật 100%</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.master')

@section('content')

<div class="position-relative" style="height: 85vh; background: url('https://source.unsplash.com/1920x1080/?travel,nature,mountain') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark" style="opacity: 0.4;"></div>
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white w-75">
        <h5 class="text-warning text-uppercase letter-spacing-2 mb-3 fadeInDown">Khám phá thế giới cùng Wanderlust</h5>
        <h1 class="display-3 fw-bold mb-4 fadeInUp">Hành Trình Vạn Dặm <br> Bắt Đầu Từ Đây</h1>
        <p class="lead mb-5 d-none d-md-block">Chúng tôi mang đến những chuyến đi không chỉ là nghỉ dưỡng, mà là trải nghiệm cuộc sống.</p>
        
        <div class="bg-white p-4 rounded-4 shadow-lg d-flex flex-wrap gap-2 justify-content-center align-items-end text-dark mx-auto" style="max-width: 900px;">
            <div class="text-start flex-grow-1">
                <label class="fw-bold small text-muted">Điểm đến</label>
                <input type="text" class="form-control border-0 bg-light mt-1" placeholder="Bạn muốn đi đâu?">
            </div>
            <div class="text-start flex-grow-1">
                <label class="fw-bold small text-muted">Ngày đi</label>
                <input type="date" class="form-control border-0 bg-light mt-1">
            </div>
            <div class="text-start flex-grow-1">
                <label class="fw-bold small text-muted">Ngân sách</label>
                <select class="form-select border-0 bg-light mt-1">
                    <option>$100 - $500</option>
                    <option>$500 - $1000</option>
                    <option>$1000+</option>
                </select>
            </div>
            <button class="btn btn-warning btn-lg px-4 text-white fw-bold"><i class="bi bi-search"></i> Tìm kiếm</button>
        </div>
    </div>
</div>

<section>
    <div class="container">
        <div class="section-title">
            <p class="text-primary fw-bold text-uppercase mb-1">Tại sao chọn chúng tôi</p>
            <h2>Mang Đến Giá Trị Thật</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 bg-light rounded-4 hover-card h-100">
                    <div class="fs-1 text-primary mb-3"><i class="bi bi-globe-americas"></i></div>
                    <h5 class="fw-bold">Mạng lưới toàn cầu</h5>
                    <p class="text-muted small">Kết nối hơn 100 quốc gia với các đối tác địa phương tin cậy.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 bg-light rounded-4 hover-card h-100">
                    <div class="fs-1 text-secondary mb-3"><i class="bi bi-cash-coin"></i></div>
                    <h5 class="fw-bold">Giá tốt nhất</h5>
                    <p class="text-muted small">Cam kết giá cạnh tranh, không phí ẩn, nhiều ưu đãi hấp dẫn.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 bg-light rounded-4 hover-card h-100">
                    <div class="fs-1 text-primary mb-3"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold">An toàn tuyệt đối</h5>
                    <p class="text-muted small">Bảo hiểm du lịch trọn gói, hỗ trợ 24/7 mọi lúc mọi nơi.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 bg-light rounded-4 hover-card h-100">
                    <div class="fs-1 text-secondary mb-3"><i class="bi bi-heart-fill"></i></div>
                    <h5 class="fw-bold">Dịch vụ tận tâm</h5>
                    <p class="text-muted small">Đội ngũ hướng dẫn viên chuyên nghiệp, nhiệt tình như người nhà.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <p class="text-secondary fw-bold text-uppercase mb-1">Điểm đến hot</p>
                <h2 class="mb-0 fw-bold">Tour Nổi Bật Tuần Này</h2>
            </div>
            <a href="{{ route('tours') }}" class="btn btn-outline-dark rounded-pill">Xem tất cả <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            @foreach($featuredTours as $tour)
            <div class="col-lg-4 col-md-6">
                <div class="card hover-card h-100 shadow-sm">
                    <div class="position-relative">
                        <span class="position-absolute top-0 end-0 bg-danger text-white px-3 py-1 m-3 rounded-pill fw-bold small">-20%</span>
                        <img src="{{ $tour->image }}" class="card-img-top" alt="{{ $tour->name }}">
                        <div class="position-absolute bottom-0 start-0 bg-white text-dark px-3 py-2 m-3 rounded fw-bold">
                            <i class="bi bi-clock"></i> {{ $tour->duration_days }} Ngày
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="text-warning small">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span class="text-muted ms-1">(4.8)</span>
                            </div>
                            <small class="text-muted"><i class="bi bi-geo-alt-fill"></i> Khởi hành: HN/HCM</small>
                        </div>
                        <h5 class="card-title fw-bold mb-3"><a href="{{ route('tours.detail', $tour->id) }}" class="text-decoration-none text-dark">{{ $tour->name }}</a></h5>
                        <p class="card-text text-secondary line-clamp-2">{{ Str::limit($tour->description, 100) }}</p>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted text-decoration-line-through">${{ $tour->price * 1.2 }}</small>
                                <h4 class="text-primary fw-bold mb-0">${{ $tour->price }}</h4>
                            </div>
                            <a href="{{ route('tours.detail', $tour->id) }}" class="btn btn-outline-primary rounded-pill px-4">Chi tiết</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="text-white text-center d-flex align-items-center justify-content-center" 
    style="background: linear-gradient(rgba(0,128,128,0.8), rgba(0,128,128,0.8)), url('https://source.unsplash.com/1600x600/?beach,vacation') fixed center/cover; height: 400px;">
    <div class="container">
        <h2 class="display-5 fw-bold mb-4">Bạn Đã Sẵn Sàng Cho Chuyến Đi Mơ Ước?</h2>
        <p class="lead mb-4 w-75 mx-auto">Đừng để cuộc sống chỉ là những chuỗi ngày lặp lại. Hãy xách balo lên và khám phá những vùng đất mới cùng ưu đãi đặc biệt dành cho thành viên mới.</p>
        <a href="#" class="btn btn-warning btn-lg px-5 py-3 rounded-pill fw-bold text-white shadow">Đăng Ký Tư Vấn Ngay</a>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-title">
            <p class="text-primary fw-bold mb-1">Khách hàng nói gì</p>
            <h2>Cảm Nhận Từ Những Chuyến Đi</h2>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="text-center p-4 shadow-sm border rounded-4">
                    <img src="https://i.pravatar.cc/150?img=1" class="rounded-circle mb-3 border border-3 border-primary p-1" width="80">
                    <p class="fst-italic text-secondary">"Chuyến đi tuyệt vời nhất tôi từng trải nghiệm. Hướng dẫn viên cực kỳ nhiệt tình và am hiểu kiến thức."</p>
                    <h6 class="fw-bold mt-3">Nguyễn Văn A</h6>
                    <small class="text-primary">Tour Châu Âu</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4 shadow-sm border rounded-4 bg-primary text-white transform-scale">
                    <img src="https://i.pravatar.cc/150?img=5" class="rounded-circle mb-3 border border-3 border-white p-1" width="80">
                    <p class="fst-italic">"Dịch vụ khách sạn và ăn uống rất đẳng cấp. Tôi chắc chắn sẽ quay lại đặt tour cho gia đình vào mùa hè tới."</p>
                    <h6 class="fw-bold mt-3">Trần Thị B</h6>
                    <small class="text-warning">Tour Nhật Bản</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4 shadow-sm border rounded-4">
                    <img src="https://i.pravatar.cc/150?img=3" class="rounded-circle mb-3 border border-3 border-primary p-1" width="80">
                    <p class="fst-italic text-secondary">"Giá cả rất hợp lý so với chất lượng dịch vụ. Các điểm tham quan được sắp xếp khoa học, không bị mệt."</p>
                    <h6 class="fw-bold mt-3">Le Hoang C</h6>
                    <small class="text-primary">Tour Thái Lan</small>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanderlust - Khám Phá Thế Giới</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #008080; /* Màu xanh Teal sang trọng */
            --secondary-color: #ff7f50; /* Màu cam san hô nổi bật */
            --light-bg: #f8f9fa;
            --dark-text: #2d3436;
        }

        body { font-family: 'Open Sans', sans-serif; color: var(--dark-text); }
        h1, h2, h3, h4, h5, h6, .navbar-brand { font-family: 'Poppins', sans-serif; }
        
        /* Custom Navbar */
        .navbar { box-shadow: 0 2px 15px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand { font-weight: 700; color: var(--primary-color) !important; font-size: 1.5rem; }
        .nav-link { font-weight: 600; color: #555 !important; transition: 0.3s; margin: 0 10px; }
        .nav-link:hover, .nav-link.active { color: var(--primary-color) !important; }
        .btn-primary { background-color: var(--primary-color); border: none; padding: 10px 25px; border-radius: 50px; font-weight: 600; transition: 0.3s; }
        .btn-primary:hover { background-color: #006666; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,128,128,0.3); }

        /* Card Effect */
        .hover-card { transition: all 0.3s ease; border: none; border-radius: 15px; overflow: hidden; }
        .hover-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .hover-card img { transition: 0.5s; height: 250px; object-fit: cover; }
        .hover-card:hover img { transform: scale(1.1); }

        /* Section Spacing */
        section { padding: 80px 0; }
        .section-title { text-align: center; margin-bottom: 50px; }
        .section-title h2 { font-weight: 700; color: var(--dark-text); position: relative; display: inline-block; }
        .section-title h2::after { content: ''; display: block; width: 60px; height: 4px; background: var(--secondary-color); margin: 15px auto 0; border-radius: 2px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-airplane-engines-fill text-warning me-2"></i>WANDERLUST</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tours') }}">Tours</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('services') }}">Dịch vụ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Thư viện</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-3 text-white" href="{{ route('contact') }}">Liên hệ ngay</a></li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4 class="text-uppercase fw-bold text-warning mb-4">Wanderlust</h4>
                    <p class="text-secondary">Chúng tôi cung cấp những trải nghiệm du lịch đẳng cấp, kết nối con người với thiên nhiên và văn hóa bản địa.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="fw-bold mb-3">Liên kết</h5>
                    <ul class="list-unstyled text-secondary lh-lg">
                        <li><a href="#" class="text-decoration-none text-secondary hover-white">Về chúng tôi</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary hover-white">Chính sách</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary hover-white">Tuyển dụng</a></li>
                        <li><a href="#" class="text-decoration-none text-secondary hover-white">Blog</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3">Liên hệ</h5>
                    <ul class="list-unstyled text-secondary lh-lg">
                        <li><i class="bi bi-geo-alt me-2"></i> 123 Đường ABC, Quận 1, TP.HCM</li>
                        <li><i class="bi bi-telephone me-2"></i> 0909 123 456</li>
                        <li><i class="bi bi-envelope me-2"></i> info@wanderlust.com</li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3">Đăng ký nhận tin</h5>
                    <p class="text-secondary small">Nhận ưu đãi hot nhất mỗi tuần.</p>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Email của bạn">
                        <button class="btn btn-warning" type="button"><i class="bi bi-send-fill"></i></button>
                    </div>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-secondary small">
                &copy; 2025 Wanderlust Travel. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
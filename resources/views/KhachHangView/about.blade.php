<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu - DeviceShop</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>
<body>
    @php
        $isMale = false;
        $displayName = session('ten_khach_hang');
        $isLogin = !empty($displayName);
        if (session('gioi_tinh') === 'NAM') {
            $isMale = true;
        }
    @endphp

    <header>
        <div class="header-bar-container">
            <a href="{{ route('KhachHang.index') }}">
                <span class="shop-name">DeviceShop</span>
            </a>

            @if ($isLogin)
                <div class="profile-dropdown">
                    <button type="button" class="profile-trigger">
                        <div class="profile-container">
                            @if ($isMale == true)
                                <img src="{{ asset('storage/avatar_icon/iconMale.svg') }}" alt="{{ $displayName ?? 'Khách hàng' }}">
                            @else
                                <img src="{{ asset('storage/avatar_icon/iconFemale.svg') }}" alt="{{ $displayName ?? 'Khách hàng' }}">
                            @endif
                            <span class="avatar-name">{{ $displayName ?? 'Khách hàng' }}</span>
                        </div>
                    </button>

                    <div class="profile-dropdown-menu">
                        <form action="{{ route('KhachHang.logout') }}" method="POST" class="profile-logout-form">
                            @csrf
                            <button type="submit" class="profile-logout-btn">
                                Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="auth-header-actions">
                    <a href="{{ route('register') }}" class="header-auth-btn header-register-btn">Đăng ký</a>
                    <a href="{{ route('login') }}" class="header-auth-btn header-login-btn">Đăng nhập</a>
                </div>
            @endif
        </div>
    </header>

    <div class="nav-container">
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="{{ route('KhachHang.index') }}">Shop</a></li>
                <li><a href="{{ route('sanphamIntroduce.index') }}">Products</a></li>
                <li><a href="{{ route('KhachHang.index') }}">About us</a></li>
                <li><a href="{{ route('KhachHang.index') }}">Contacts</a></li>
            </ul>
        </nav>
    </div>

    <main class="about-page">
        <section class="about-hero">
            <span class="about-badge">Về DeviceShop</span>
            <h1>Nền tảng mua sắm thiết bị trực tuyến rõ ràng, nhanh gọn</h1>
            <p class="about-lead">
                DeviceShop xây dựng trải nghiệm chọn mua sản phẩm tập trung vào thông tin minh bạch,
                kiểm tra tồn kho theo thời gian thực và quy trình đặt hàng - thanh toán trực tiếp gọn gàng.
            </p>
        </section>

        <section class="about-grid">
            <article class="about-card">
                <h2>Danh mục rõ ràng</h2>
                <p>
                    Phân loại thiết bị theo nhu cầu sử dụng thực tế, hiển thị đầy đủ đơn giá và số lượng tồn kho
                    để bạn dễ dàng lựa chọn.
                </p>
            </article>

            <article class="about-card">
                <h2>Đặt hàng minh bạch</h2>
                <p>
                    Cho phép xem lại thông tin người mua, sản phẩm, số lượng và tổng tiền trước khi xác nhận tạo đơn.
                </p>
            </article>

            <article class="about-card">
                <h2>Thanh toán thuận tiện</h2>
                <p>
                    Hỗ trợ thanh toán chuyển khoản qua mã QR trực tiếp trên giao diện với trạng thái đơn hàng cập nhật rõ ràng.
                </p>
            </article>
        </section>

        <section class="about-highlights">
            <h2>Cam kết vận hành của chúng tôi</h2>
            <ul class="about-list">
                <li><strong>Thông tin sản phẩm chính xác:</strong> Giá bán và số lượng tồn kho được kiểm tra trực tiếp trước khi lập đơn hàng.</li>
                <li><strong>Quy trình khép kín:</strong> Từ bước xem lại đơn tạm thời, xác nhận đặt hàng đến thanh toán đều theo dõi được trạng thái.</li>
                <li><strong>Hỗ trợ liên tục:</strong> Mọi thay đổi trạng thái đơn hàng và thanh toán đều được ghi nhận để dễ kiểm tra khi cần.</li>
            </ul>
        </section>

        <section class="about-cta">
            <div>
                <p class="about-cta-title">Sẵn sàng chọn thiết bị phù hợp cho bạn ?</p>
                <p class="about-cta-sub">Khám phá danh sách sản phẩm hiện có hoặc quay lại trang chủ cửa hàng.</p>
            </div>
            <div class="about-cta-actions">
                <a href="{{ route('sanphamIntroduce.index') }}" class="about-btn-primary">Xem sản phẩm</a>
                <a href="{{ route('KhachHang.index') }}" class="about-btn-secondary">Trang chủ</a>
            </div>
        </section>
    </main>
</body>
</html>
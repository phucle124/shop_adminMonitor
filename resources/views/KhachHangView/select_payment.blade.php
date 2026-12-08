<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Chọn phương thức thanh toán</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @php
        $isMale = false;
        $displayName = session('ten_khach_hang');
        $isLogin = !empty($displayName);
        if(session('gioi_tinh') === 'NAM')  $isMale = true;

        $masp = null;
        if($isLogin) $masp = $donhang['san_pham']['masp'];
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
                            @if ($isMale === true)
                                <img src="{{ asset('storage/avatar_icon/iconMale.svg') }}">
                            @else
                                <img src="{{ asset('storage/avatar_icon/iconFemale.svg') }}">
                            @endif
                            <span class="avatar-name">{{ $displayName }}</span>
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
                <li><a href="{{ route('about.index') }}">About us</a></li>
                <li><a href="{{ route('contact.index') }}">Contacts</a></li>
            </ul>
        </nav>
    </div>


    <main class="payment-page">
        <div class="payment-card">
            <h1 class="payment-title">Chọn Phương Thức Thanh Toán</h1>
            <p class="payment-subtitle">Vui lòng chọn phương thức thanh toán trước khi xem lại đơn hàng tạm thời.</p>

            @if (session('error'))
                <div class="payment-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if (!empty($donhang))
                <div class="payment-summary">
                    <div class="payment-summary-row">
                        <span>Sản phẩm:</span>
                        <strong>{{ $donhang['san_pham']['tensp']}}</strong>
                    </div>
                    <div class="payment-summary-row">
                        <span>Số lượng:</span>
                        <strong>{{ $donhang['san_pham']['soluong_mua']}}</strong>
                    </div>
                    <div class="payment-summary-row">
                        <span>Thành tiền:</span>
                        <strong class="payment-total">
                            {{ number_format($donhang['san_pham']['tongtien'], 0, ',', '.') }} đ
                        </strong>
                    </div>
                </div>
            @endif

            <form action="{{ route('payment.store') }}" method="POST">
                @csrf

                <div class="payment-options">
                    <label class="payment-option payment-option-active">
                        <input type="radio" name="pt_thanhtoan" value="QR" checked required>
                        <span class="payment-option-content">
                            <span class="payment-option-name">Thanh toán QR</span>
                            <span class="payment-option-desc">Thanh toán nhanh qua mã VietQR với thông tin chuyển khoản tự động.</span>
                        </span>
                    </label>

                    <label class="payment-option payment-option-disabled">
                        <input type="radio" name="pt_thanhtoan" value="COD" disabled>
                        <span class="payment-option-content">
                            <span class="payment-option-name">Trả tiền mặt COD</span>
                            <span class="payment-option-desc">Hiện chưa hỗ trợ thanh toán tiền mặt khi nhận hàng.</span>
                            <span class="payment-badge-disabled">Tạm ngưng hỗ trợ</span>
                        </span>
                    </label>
                </div>

                <div class="payment-actions">
                    <a href="{{ route('sanpham.show', ['masp' => $masp]) }}" class="payment-btn-cancel">Quay lại</a>
                    <button type="submit" class="payment-btn-submit">Xác nhận</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
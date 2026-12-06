<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - DeviceShop</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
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

    <main class="contact-page">
        <div class="contact-header">
            <h1>Liên hệ với chúng tôi</h1>
            <p>Gửi câu hỏi hoặc yêu cầu hỗ trợ về sản phẩm và đơn hàng tại DeviceShop.</p>
        </div>

        @if (session('success'))
            <div class="contact-alert contact-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="contact-alert contact-alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ url('/sendMessage') }}" method="POST" class="contact-form">
            @csrf
            <input type="text" name="Name" class="contact-field" placeholder="Tên người dùng" value="{{ $displayName }}" required>
            <input type="email" name="Email" class="contact-field" placeholder="Địa chỉ email" value="{{ old('Email') }}"required>
            <textarea name="Message" class="contact-field contact-textarea" placeholder="Tin nhắn"required>{{ old('Message') }}</textarea>

            <div class="btn-contact">
                <button type="submit" class="contact-submit-btn">GỬI TIN NHẮN</button>
            </div>
        </form>
    </main>
</body>
</html>
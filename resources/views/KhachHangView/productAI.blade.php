<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sản phẩm có tích hợp AI</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body> 

    @php
        $isMale = false;
        $displayName = session('ten_khach_hang');
        $isLogin = !empty($displayName);
        if(session('gioi_tinh') === 'NAM')  $isMale = true;
    @endphp

    <header>
        <div class="header-bar-container">
            <a href="{{ route('KhachHang.index') }}">
                <span class="shop-name">DeviceShop</span>
            </a>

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

    <div class="back-link-container">
        <a href="{{ route('sanphamIntroduce.index') }}" class="back-to-products-btn"> Quay lại </a>
    </div>

    <h1 class="page-title" style="padding: 35px; color: #45FFA5;">Phân Khúc Tích Hợp AI</h1>

    <div class="product-grid">
       
        @foreach ($dssp3 as $sp)
            <div class="product-card">
                <a href="{{ route('sanpham.show', ['masp' => $sp->masp]) }}">
                    <img class="product-img" src="{{ asset('storage/' . $sp->hinh) }}" >
                    <h2 class="tensp">{{ $sp->tensp }}</h2>
                    <p class="don-gia">{{ $sp->dongia }}</p>
             
                </a>
            </div>
        @endforeach

    </div>
</body>
</html>
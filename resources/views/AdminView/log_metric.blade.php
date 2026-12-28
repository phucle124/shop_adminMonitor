<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Log chỉ số - Sự kiện xử lý & dịch vụ thanh toán qr</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="index-admin-body">

    <header class="topbar">
        <div class="topbar-title">Quản trị hệ thống</div>
        <div class="topbar-right">
            
            <span><strong>{{ session('admin_ten') }}</strong></span>
            <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">Đăng xuất</button>
            </form>
        </div>
    </header>

    <div class="admin-layout">
        <aside class="sidebar">
            
            <div class="nav-label">Danh mục log</div>

            <a href="{{ route('admin.logactkhach') }}" class="nav-item">
                <span>1. Activity log khách</span>
            </a>
            <a href="{{ route('admin.logtrangthai') }}" class="nav-item">
                <span>2. Log trạng thái</span>
            </a>
            <a href="{{ route('admin.loghethong') }}" class="nav-item">
                <span>3. Log hệ thống</span>
            </a>
            <a href="{{ route('admin.logchiso') }}" class="nav-item active">
                <span>4. Log chỉ số</span>
            </a>
        </aside>

        <div class="main-wrapper">
            <main class="content">
                <h1 class="page-heading">Tốc độ xử lý/Thời gian phản hồi</h1>
                <section class="panel">
                    <form action="{{ route('admin.logchiso') }}" method="GET" class="filter-bar">
                        <select name="loai">
                            <option value="" {{ $loai === '' ? 'selected' : '' }}>-- Tất cả loại chỉ số --</option>
                            <option value="TOCDO_XULY_DH" {{ $loai === 'TOCDO_XULY_DH' ? 'selected' : '' }}>Thời gian xử lý đơn hàng</option>
                            <option value="RESPONSE_TIME_VQR_API" {{ $loai === 'RESPONSE_TIME_VQR_API' ? 'selected' : '' }}>Thời gian mã QR phản hồi</option>
                            
                        </select>

                        

                        <select name="khunggio">
                            <option value="" {{ $khunggio === 0 ? 'selected' : '' }}>-- Tất cả khung giờ --</option>
                            <option value="12" {{ $khunggio === 12 ? 'selected' : '' }}>Trong 12h</option>
                            <option value="24" {{ $khunggio === 24 ? 'selected' : '' }}>Trong 24h</option>
                        </select>

                        <input type="text" name="ma" value="{{ $ma }}" placeholder="Nhập mã nhóm">

                        <button type="submit" class="btn-filter">Lọc dữ liệu</button>
                        <a href="{{ route('admin.logchiso') }}" class="btn-reset">Xóa lọc</a>
                    </form>

                    <div class="chart-box">
                        <div class="chart-header">
                            <span>-Biểu đồ sẽ được phát triển sau-</span>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Mã sự kiện/dịch vụ</th>
                                    <th>Loại chỉ số</th>
                                    <th>Giá trị cụ thể</th>
                
                                </tr>
                            </thead>
                            @forelse ($nhomLog as $maNhom => $items)
                                <tbody>
                                    <tr class="group-row">
                                        <td colspan="4" class="mono-code">Nhóm: {{ $maNhom ?: 'KHONG_CO_MA_NHOM' }}</td>
                                    </tr>
                                    @foreach ($items as $item)
                                    @php
                                        $rawMa = ($item->ma_dichvu ?? '');
                                        $donvi = strtolower($item->donvi);
                                        $madichvu = \Illuminate\Support\Str::after($rawMa, 'VQR');
                                    @endphp
                                        <tr>
                                            <td>{{ $item->created_at }}</td>
                                            <td>{{ $madichvu }}</td>
                                            <td><span class="pill">{{ $item->loai_chiso }}</span></td>
                                            <td>{{ $item->giatri }} {{$donvi}}</td>
                                            
                                        </tr>
                                    @endforeach
                                </tbody>
                            @empty
                                <tbody>
                                    <tr>
                                        <td>Chưa có bản ghi</td>
                                    </tr>
                                </tbody>
                            @endforelse
                        </table>
                        <div class="pagination-wrap">
                            {{ $logs->links() }}
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
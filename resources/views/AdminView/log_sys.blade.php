<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Log Hệ thống</title>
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
            <a href="{{ route('admin.loghethong') }}" class="nav-item active">
                <span>3. Log hệ thống</span>
            </a>
            <a href="{{ route('admin.logchiso') }}" class="nav-item">
                <span>4. Log chỉ số</span>
            </a>
        </aside>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Sự kiện</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $row)
                        @php
                            $tenLoai = match ($row->loai_log) {
                                'DONHANG_TAO' => 'Tạo đơn hàng',
                                'QR_TAO' => 'Tạo mã QR',
                                'QR_XACNHAN', 'THANHTOAN_THANHCONG' => 'Xác nhận thanh toán',
                                'DONHANG_HUY', 'THANHTOAN_LOI' => 'Hủy / lỗi xử lý',
                                default => $row->loai_log,
                            };
                        @endphp
                        <tr>
                            <td class="mono-code">{{ $row->created_at }}</td>
                            <td>
                                {{ $tenLoai }}
                                @if ($row->ma_doituong) — mã {{ $row->ma_doituong }} @endif
                                @if ($row->makh) (KH: {{ $row->makh }}) @endif
                                @if ($row->trangthai_dh) · ĐH: {{ $row->trangthai_dh }} @endif
                                @if ($row->trangthai_tt) · TT: {{ $row->trangthai_tt }} @endif
                                @if ($row->thoigian_xuly !== null) · {{ $row->thoigian_xuly }} {{ $row->donvi ?: 'ms' }} @endif
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="empty-cell">Chưa có bản ghi khớp bộ lọc.</td>
                            </tr>
                        @endforelse
                </tbody>
            </table>
        </div>  
    </div>
    
</body>
</html>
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
                    @if ($logs->isEmpty())
                        <tr>
                            <td colspan="2" class="empty-cell">Chưa có bản ghi khớp bộ lọc.</td>
                        </tr>
                    @else
                        @foreach ($logs as $row)
                            <tr>
                                <td class="mono-code">{{ $row->created_at }}</td>
                                <td>
                                    @if ($row->makh)
                                        (Khách hàng có mã số là: {{ $row->makh }})
                                        @if ($row->loai_log === 'KHACH_DANG_NHAP_OK') đã đăng nhập thành công
                                        @elseif ($row->loai_log === 'KHACH_DANG_NHAP_FAILED') đã đăng nhập thất bại
                                        @endif
                                    @endif

                                    @if ($row->trangthai_dh) , đã đặt đơn hàng số: #{{ $row->ma_doituong }} ở trạng thái: {{ $row->trangthai_dh }}
                                    @endif
                                    
                                    @if ($row->thoigian_xuly !== null)
                                        @php
                                            $donvi = strtolower($row->donvi);
                                        @endphp
                                        {{ $row->thoigian_xuly }} {{ $donvi }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>  
    </div>
    
</body>
</html>
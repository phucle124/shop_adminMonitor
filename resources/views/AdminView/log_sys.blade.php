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
                            <td colspan="2" class="empty-cell">Chưa có bản ghi.</td>
                        </tr>
                    @else
                        @foreach ($logs as $row)
                        @php
                            // use Illuminate\Support\Str;

                            $madoituong  = '';
                            if($row->loai_log === 'PHAN_HOI_VIETQR' || $row->loai_log === 'TRANG_THAI_GIAO_DICH_QR')
                                $madoituong = Illuminate\Support\Str::after($row->ma_doituong,'VQR');
                        @endphp
                        <tr>
                            <td class="mono-code">{{ $row->created_at }}</td>
                            <td>
                                @if ($row->loai_log === 'KHACH_DANG_NHAP_OK')
                                    Khách hàng {{ $row->makh }} đã đăng nhập thành công.
                                @elseif ($row->loai_log === 'KHACH_DANG_NHAP_FAILED')
                                    Khách hàng {{ $row->makh }} đăng nhập thất bại.

                                {{-- @else Người dùng không rõ ( UNKNOWN ) đã cố đăng nhập --}}
                                
                                @elseif (!empty($row->trangthai_dh) && ($row->loai_log ===  'KHOI_TAO_DON_HANG' || $row->loai_log === 'TRANG_THAI_DON_HANG'))
                                    @if ($row->trangthai_dh === 'CHO_XAC_NHAN')
                                        Đơn hàng #{{ $madoituong ?: 'UNKNOWN' }} đang chờ xác nhận
                                    @else
                                        Đơn hàng #{{ $madoituong ?: 'UNKNOWN' }} đơn hàng đã được xác nhận
                                    @endif

                                    @if (!empty($row->makh))
                                        (KH: {{ $row->makh }})
                                    @endif

                                    @if ($row->trangthai_tt === 'CHUA_THANH_TOAN')
                                        , chưa thanh toán.
                                    @elseif ($row->trangthai_tt === 'DA_THANH_TOAN')
                                        , đã thanh toán.
                                    @else
                                        
                                    @endif
                                @else
                                    Sự kiện {{ $row->loai_log ?: 'UNKNOWN' }}
                                    @if ($row->ma_doituong)
                                        (#{{ $row->ma_doituong }})
                                    @endif
                                @endif

                                @if ($row->thoigian_xuly !== null)
                                @php
                                    $tgianxuly = ($row->thoigian_xuly ?: 'UNKNOWN');
                                    $donvi = strtolower($row->donvi);
                                @endphp
                                     {{ $tgianxuly }} {{ $donvi }}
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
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
                                $rawMa = (string) ($row->ma_doituong ?? '');
                                $isQrLog = in_array($row->loai_log, ['PHAN_HOI_VIETQR', 'TRANG_THAI_GIAO_DICH_QR'], true);
                                $madoituong = $isQrLog && str_contains($rawMa, 'VQR')
                                    ? trim(\Illuminate\Support\Str::after($rawMa, 'VQR'))
                                    : $rawMa;
                            @endphp
                            <tr>
                                <td class="mono-code">{{ $row->created_at }}</td>
                                <td>
                                    @if ($row->loai_log === 'KHACH_DANG_NHAP_OK')
                                        Khách hàng {{ $row->makh ?: 'UNKNOWN' }} đã đăng nhập thành công.
                                    @elseif ($row->loai_log === 'KHACH_DANG_NHAP_FAILED')
                                        Khách hàng {{ $row->makh ?: 'UNKNOWN' }} đăng nhập thất bại.
                                    @elseif ($row->loai_log === 'KHOI_TAO_DON_HANG')
                                        Đã khởi tạo đơn hàng số: #{{ $madoituong ?: 'UNKNOWN' }}.
                                    @elseif ($row->loai_log === 'PHAN_HOI_VIETQR')
                                        Phản hồi VietQR cho mã: #{{ $madoituong ?: 'UNKNOWN' }}.
                                    @elseif ($row->loai_log === 'TRANG_THAI_GIAO_DICH_QR')
                                        Giao dịch QR #{{ $madoituong ?: 'UNKNOWN' }} ở trạng thái: {{ $row->trangthai_dh ?: 'UNKNOWN' }}
                                        @if ($row->trangthai_tt === 'SUCCESS')
                                            , thanh toán thành công.
                                        @elseif ($row->trangthai_tt === 'FAILED')
                                            , thanh toán thất bại.
                                        @elseif (!empty($row->trangthai_tt))
                                            , {{ $row->trangthai_tt }}.
                                        @else
                                            .
                                        @endif
                                    @elseif (!empty($row->trangthai_dh))
                                        @if ($row->trangthai_dh === 'CHO_XAC_NHAN')
                                            Đơn hàng số: #{{ $madoituong ?: 'UNKNOWN' }} đang chờ xác nhận
                                        @elseif ($row->trangthai_dh === 'DA_XAC_NHAN')
                                            Đơn hàng số: #{{ $madoituong ?: 'UNKNOWN' }} đã được xác nhận
                                        @else
                                            Đơn hàng số: #{{ $madoituong ?: 'UNKNOWN' }} ở trạng thái: {{ $row->trangthai_dh }}
                                        @endif

                                        @if (!empty($row->makh))
                                            (KH: {{ $row->makh }})
                                        @endif

                                        @if ($row->trangthai_tt === 'CHUA_THANH_TOAN')
                                            , chưa thanh toán.
                                        @elseif ($row->trangthai_tt === 'DA_THANH_TOAN')
                                            , đã thanh toán.
                                        @elseif (!empty($row->trangthai_tt))
                                            , {{ $row->trangthai_tt }}.
                                        @else
                                            .
                                        @endif
                                    @else
                                        Sự kiện {{ $row->loai_log ?: 'UNKNOWN' }}
                                        @if ($madoituong !== '')
                                            (#{{ $madoituong }})
                                        @endif
                                    @endif

                                    @if ($row->thoigian_xuly !== null && $row->thoigian_xuly !== '')
                                        @php
                                            $tgianxuly = $row->thoigian_xuly;
                                            $donvi = strtolower((string) ($row->donvi ?: 'ms'));
                                        @endphp
                                        · {{ $tgianxuly }} {{ $donvi }}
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
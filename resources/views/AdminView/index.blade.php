<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giám sát Log - DeviceShop Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="index-admin-body">
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="brand">
                DeviceShop Monitor
                <span>Hệ thống theo dõi Log</span>
            </div>

            <div class="nav-label">Danh mục Log (4)</div>


            <a href="{{ route('admin.logactkhach') }}" class="nav-item">
                <span>1. Activity log khách</span>
            </a>
            <a href="{{ route('admin.logtrangthai') }}" class="nav-item active">
                <span>2. Log trạng thái</span>
            </a>
            <div class="nav-item disabled">
                <span>3. Log hệ thống</span>
                <span class="badge-soon">Chờ làm</span>
            </div>
            <div class="nav-item disabled">
                <span>4. Log chỉ số</span>
                <span class="badge-soon">Chờ làm</span>
            </div>
        </aside>

        <div class="main-wrapper">
            <header class="topbar">
                <h1 class="topbar-title">Log trạng thái (Đơn hàng & Giao dịch QR)</h1>
                <div class="topbar-right">
                    <span>Quản trị: <strong>{{ session('admin_ten') }}</strong></span>
                    <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-logout">Đăng xuất</button>
                    </form>
                </div>
            </header>

            <main class="content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-title">Tổng bản ghi log_trangthai</div>
                        <div class="stat-value">{{ $tongLog }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Log đơn hàng (DON_HANG)</div>
                        <div class="stat-value">{{ $tongDonHang }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Log giao dịch QR (GIAO_DICH_QR)</div>
                        <div class="stat-value">{{ $tongGiaoDich }}</div>
                    </div>
                </div>

                <section class="panel">
                    @php

                        //Lấy từ selector và input => Gửi về Controller
                        $loai = $loai ?? '';
                        $khunggio = (int) ($khunggio ?? '');
                        $ma = $ma ?? '';
                    @endphp
                    <form action="{{ route('admin.logtrangthai') }}" method="GET" class="filter-bar">
                        <select name="loai">
                            <option value="" {{ $loai === '' ? 'selected' : '' }}>-- Tất cả loại đối tượng --</option>
                            <option value="DON_HANG" {{ $loai === 'DON_HANG' ? 'selected' : '' }}>ĐƠN HÀNG</option>
                            <option value="GIAO_DICH_QR" {{ $loai === 'GIAO_DICH_QR' ? 'selected' : '' }}>GIAO DỊCH QR</option>
                        </select>

                        <select name="khunggio">
                            <option value="" {{ $khunggio === 0 ? 'selected' : '' }}>-- Tất cả khung giờ --</option>
                            <option value="12" {{ $khunggio === 12 ? 'selected' : '' }}>Trong 12h</option>
                            <option value="24" {{ $khunggio === 24 ? 'selected' : '' }}>Trong 24h</option>
                        </select>

                        <input type="text"name="ma"value="{{ $ma }}" placeholder="Nhập mã đơn hàng">

                        <button type="submit" class="btn-filter">Lọc dữ liệu</button>
                        <a href="{{ route('admin.logtrangthai') }}" class="btn-reset">Xóa lọc</a>

                        <a href="{{ route('logTT.export', request()->only(['loai', 'khunggio', 'ma', 'from', 'to'])) }}" class="btn-filter">Xuất CSV</a>
                    </form>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Mã Log</th>
                                    <th>Loại đối tượng</th>
                                    <th>Mã đối tượng</th>
                                    <th>Trạng thái đơn hàng</th>
                                    <th>Trạng thái thanh toán</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($logs as $item)
                                    <tr>
                                        <td>{{ $item->created_at }}</td>
                                        <td>#{{ $item->malog_tt }}</td>
                                        <td>
                                            @if ($item->loai_doituong === 'DON_HANG')
                                                <span class="pill pill-dh">DON_HANG</span>

                                            @elseif ($item->loai_doituong === 'GIAO_DICH_QR')
                                                <span class="pill pill-qr">GIAO_DICH_QR</span>
            
                                            @endif
                                        </td>
                                        <td><strong>{{ $item->ma_doituong }}</strong></td>
                                        <td>{{ $item->trangthai_dh }}</td>
                                        <td>{{ $item->trangthai_tt }}</td>
                                        
                                    </tr>
                                
                                @endforeach
                            </tbody>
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
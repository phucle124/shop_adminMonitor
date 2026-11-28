<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity log khách - DeviceShop Admin</title>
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
            <a href="{{ route('admin.logactkhach') }}" class="nav-item active">
                <span>1. Activity log khách</span>
            </a>
            <a href="{{ route('admin.logtrangthai') }}" class="nav-item">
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
                <h1 class="topbar-title">Activity log khách (Hoạt động đăng nhập)</h1>
                <div class="topbar-right">
                    <span>Quản trị: <strong>{{ session('admin_ten', 'Admin') }}</strong></span>
                    <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-logout">Đăng xuất</button>
                    </form>
                </div>
            </header>

            <main class="content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-title">Tổng bản ghi activity log</div>
                        <div class="stat-value">{{ $tongLog ?? 0 }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Đăng nhập thành công (LOGIN_SUCCESS)</div>
                        <div class="stat-value">{{ $tongLoginSuccess ?? 0 }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Đăng nhập thất bại (LOGIN_FAILED)</div>
                        <div class="stat-value">{{ $tongLoginFailed ?? 0 }}</div>
                    </div>
                </div>

                <section class="panel">
                    <form action="{{ route('admin.logactkhach') }}" method="GET" class="filter-bar">
                        <select name="loai">
                            <option value="">-- Tất cả hành động --</option>
                            <option value="LOGIN_SUCCESS" {{ ($loai ?? '') === 'LOGIN_SUCCESS' ? 'selected' : '' }}>LOGIN_SUCCESS</option>
                            <option value="LOGIN_FAILED" {{ ($loai ?? '') === 'LOGIN_FAILED' ? 'selected' : '' }}>LOGIN_FAILED</option>
                        </select>

                        <input
                            type="text"
                            name="ma"
                            value="{{ $ma ?? '' }}"
                            placeholder="Nhập mã khách hàng..."
                        >

                        <button type="submit" class="btn-filter">Lọc dữ liệu</button>
                        <a href="{{ route('admin.logactkhach') }}" class="btn-reset">Xóa lọc</a>

                        <a href="{{ route('logs.export', array_merge(request()->only(['loai', 'ma', 'from', 'to']), ['nguon' => 'activity_khach'])) }}" class="btn-filter">Xuất CSV</a>
                    </form>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Mã Log</th>
                                    <th>Mã khách hàng</th>
                                    <th>Loại hành động</th>
                                    <th>Thời gian tạo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $item)
                                    <tr>
                                        <td>#{{ $item->malog_act_khach ?? $item->id ?? '-' }}</td>
                                        <td><strong>{{ $item->makh ?? $item->ma_kh ?? '-' }}</strong></td>
                                        <td>
                                            @if (($item->loai_hanhdong ?? '') === 'LOGIN_SUCCESS')
                                                <span class="pill pill-dh">LOGIN_SUCCESS</span>
                                            @elseif (($item->loai_hanhdong ?? '') === 'LOGIN_FAILED')
                                                <span class="pill pill-qr">LOGIN_FAILED</span>
                                            @else
                                                <span>{{ $item->loai_hanhdong ?? '-' }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->created_at }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="empty-state">Chưa có dữ liệu activity log khách nào.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrap">
                        {{ $logs->links() }}
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
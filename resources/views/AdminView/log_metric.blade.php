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
    @php
        $loai = $loai ?? '';
        $khunggio = (int) ($khunggio ?? 0);
        $ma = $ma ?? '';
        $summary = $summary ?? ['count' => 0, 'avg' => 0, 'p95' => 0, 'max' => 0];
        $metricTypes = $metricTypes ?? [];
        $groupedLogs = $groupedLogs ?? collect();
        $labels = $chartSeries['labels'] ?? [];
        $values = $chartSeries['values'] ?? [];
        $maxVal = !empty($values) ? max($values) : 0;
    @endphp

    <header class="topbar">
        <div class="topbar-title">Quản trị hệ thống</div>
        <div class="topbar-right">
            <span class="user-dot"></span>
            <span><strong>{{ session('admin_ten') ?: 'Phú' }}</strong></span>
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
            <div class="nav-item disabled">
                <span>3. Log hệ thống</span>
                <span class="badge-soon">Chờ làm</span>
            </div>
            <a href="{{ route('admin.logchiso') }}" class="nav-item active">
                <span>4. Log chỉ số</span>
            </a>
        </aside>

        <div class="main-wrapper">
            <main class="content">
                <h1 class="page-heading">Tốc độ xử lý/Thời gian phản hồi</h1>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-title">Bản ghi khớp lọc</div>
                        <div class="stat-value">{{ number_format((int) ($summary['count'] ?? 0)) }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Trung bình (ms)</div>
                        <div class="stat-value">{{ number_format((float) ($summary['avg'] ?? 0), 3) }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">P95 (ms)</div>
                        <div class="stat-value">{{ number_format((float) ($summary['p95'] ?? 0), 3) }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-title">Cao nhất (ms)</div>
                        <div class="stat-value">{{ number_format((float) ($summary['max'] ?? 0), 3) }}</div>
                    </div>
                </div>

                <section class="panel">
                    <form action="{{ route('admin.logchiso') }}" method="GET" class="filter-bar">
                        <select name="loai">
                            <option value="" {{ $loai === '' ? 'selected' : '' }}>-- Tất cả loại chỉ số --</option>
                            @foreach ($metricTypes as $type)
                                <option value="{{ $type }}" {{ $loai === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>

                        <select name="khunggio">
                            <option value="" {{ $khunggio === 0 ? 'selected' : '' }}>-- Tất cả khung giờ --</option>
                            <option value="12" {{ $khunggio === 12 ? 'selected' : '' }}>Trong 12h</option>
                            <option value="24" {{ $khunggio === 24 ? 'selected' : '' }}>Trong 24h</option>
                        </select>

                        <input type="text" name="ma" value="{{ $ma }}" placeholder="Nhập mã nhóm / mã dịch vụ">

                        <button type="submit" class="btn-filter">Lọc dữ liệu</button>
                        <a href="{{ route('admin.logchiso') }}" class="btn-reset">Xóa lọc</a>
                    </form>

                    <div class="chart-box">
                        <div class="chart-header">
                            <span>Biểu đồ giá trị (ms) — {{ count($values) }} mẫu gần nhất</span>
                            <span>Max: {{ number_format((float) $maxVal, 3) }} ms</span>
                        </div>
                        @if (!empty($values) && $maxVal > 0)
                            <div class="bar-chart">
                                @foreach ($values as $idx => $val)
                                    @php
                                        $pct = max(2, min(100, round(((float) $val / (float) $maxVal) * 100, 1)));
                                        $lbl = $labels[$idx] ?? '';
                                    @endphp
                                    <div class="bar-col" title="{{ $lbl }} — {{ number_format((float) $val, 3) }} ms">
                                        <div class="bar-fill" style="--bar-h: {{ $pct }}%;"></div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-cell">Chưa có dữ liệu để vẽ biểu đồ.</div>
                        @endif
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Mã Log</th>
                                    <th>Mã dịch vụ</th>
                                    <th>Loại chỉ số</th>
                                    <th>Giá trị</th>
                                    <th>Đơn vị</th>
                                </tr>
                            </thead>
                            @forelse ($groupedLogs as $maNhom => $items)
                                <tbody>
                                    <tr class="group-row">
                                        <td colspan="6" class="mono-code">Nhóm: {{ $maNhom }} ({{ $items->count() }} bản ghi)</td>
                                    </tr>
                                    @foreach ($items as $item)
                                        <tr>
                                            <td class="mono-code">{{ $item->created_at }}</td>
                                            <td class="mono-code">#{{ data_get($item, 'malog_chiso', data_get($item, 'id')) }}</td>
                                            <td class="mono-code">{{ data_get($item, 'ma_dichvu') ?: '—' }}</td>
                                            <td><span class="pill">{{ data_get($item, 'loai_chiso') }}</span></td>
                                            <td>{{ number_format((float) data_get($item, 'giatri', 0), 3) }}</td>
                                            <td>{{ data_get($item, 'donvi', 'ms') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            @empty
                                <tbody>
                                    <tr>
                                        <td colspan="6" class="empty-cell">Chưa có bản ghi log_chiso khớp bộ lọc.</td>
                                    </tr>
                                </tbody>
                            @endforelse
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
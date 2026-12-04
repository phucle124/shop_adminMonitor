<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng</title>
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

    

    <div class="checkout-container">
        <h1>Xem Lại Đơn Hàng Tạm Thời</h1>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="section-box">
            <h3>Thông tin người mua</h3>
            <div class="info-row">
                <span>Mã khách hàng:</span>
                <strong>{{ $donhang['khach_hang']['ma_khach_hang'] }}</strong>
            </div>
            <div class="info-row">
                <span>Họ và tên:</span>
                <strong>{{ $donhang['khach_hang']['ten_khach_hang'] }}</strong>
            </div>
        </div>

        <div class="section-box">
            <h3>Sản phẩm đã chọn</h3>
            <div class="product-summary">
                <img src="{{ asset('storage/' . $donhang['san_pham']['hinh']) }}" alt="{{ $donhang['san_pham']['tensp'] }}">
                <div class="product-details">
                    <h4 class="checkout-product-title">{{ $donhang['san_pham']['tensp'] }}</h4>
                    <p class="checkout-product-price">Đơn giá: {{ number_format($donhang['san_pham']['dongia'], 0, ',', '.') }} đ</p>
                </div>
                <div>
                    <span>Số lượng: <strong>{{ $donhang['san_pham']['soluong_mua'] }}</strong></span>
                </div>
            </div>

            <div class="total-price">
                Thành tiền: {{ number_format($donhang['san_pham']['tongtien'], 0, ',', '.') }} đ
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('sanphamIntroduce.index') }}" class="btn btn-back">&lt;- Chọn sản phẩm khác</a>

            <form action="{{ route('donhang.confirm') }}" method="POST" class="checkout-confirm-form">
                @csrf
                <button type="submit" class="btn btn-confirm">Xác Nhận Đặt Hàng</button>
            </form>

            <a href="{{ route('donhangtmp.cancel') }}" class="btn btn-cancel">Hủy</a>
        </div>
    </div>

    {{-- POPUP --}}
    @if (!empty($open_qr_modal) && isset($donHang))
        @php
            $qrCreatedAt = null;
            $qrExpiresAt = null;

            if(!empty($donHang->qr_created_at)){
                $qrCreatedAt = Carbon\Carbon::parse($donHang->qr_created_at, 'Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s');
            }
            
            if (!empty($donHang->qr_expires_at)) {
                $qrExpiresAt = Carbon\Carbon::parse($donHang->qr_expires_at, 'Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s');
            }
        @endphp
        <div class="qr-modal-overlay">
            <div class="qr-modal-box">

                <h2 class="qr-modal-title">
                    Thanh Toán Đơn Hàng #{{ $donHang->madh }}
                </h2>

                <div class="qr-order">
                    <div><strong>Mã đơn hàng:</strong> {{ $donHang->madh }}</div>

                    <div>
                        <strong>Tổng tiền:</strong>
                        <span class="qr-order-amount">
                            {{ number_format((float) ($qrInfo['amount'] ?? $donHang->tongtien), 0, ',', '.') }} đ
                        </span>
                    </div>

                    <div><strong>Trạng thái thanh toán:</strong> {{ $donHang->trangthai_thanhtoan }}</div>
                    <div><strong>Trạng thái đơn hàng:</strong> {{ $donHang->trangthai_donhang }}</div>

                    <div><strong>Thời điểm tạo QR:</strong> {{ $qrCreatedText ?? ($qrCreatedAt ?? '--') }}</div>
                    <div><strong>Hết hạn QR (15 phút):</strong> {{ $qrExpiresText ?? ($qrExpiresAt ?? '--') }}</div>

                    @if (!empty($qrInfo))
                        <hr class="qr-meta-divider">

                        <div><strong>Ngân hàng:</strong> {{ $qrInfo['bankName'] ?? '' }} ({{ $qrInfo['bankCode'] ?? '' }})</div>
                        <div><strong>Số tài khoản:</strong> {{ $qrInfo['bankAccount'] ?? '' }}</div>
                        <div><strong>Chủ tài khoản:</strong> {{ $qrInfo['userBankName'] ?? '' }}</div>
                        <div><strong>Nội dung CK:</strong> {{ $qrInfo['content'] ?? (string) $donHang->madh }}</div>
                    @endif
                </div>

                <div class="qr-link-box">
                    @if (!empty($qrLink))
                        <p class="qr-link-hint">
                            Nhấn nút bên dưới để mở trang VietQR và quét mã thanh toán:
                        </p>
                        <a href="{{ $qrLink }}" target="_blank" rel="noopener noreferrer" class="qr-open-btn">
                            Mở Trang QR VietQR
                        </a>
                        <div class="qr-link-url">
                            {{ $qrLink }}
                        </div>
                    @else
                        <div class="qr-link-empty">
                            Chưa lấy được liên kết QR VietQR. Bạn có thể chuyển khoản thủ công theo thông tin phía trên.
                        </div>
                    @endif
                </div>

                    

                    <div id="qrPaymentPanel" class="qr-payment-panel">

                        <div class="qr-countdown-box">
                            <div>
                                <strong>Thời gian còn lại:</strong>
                                <span id="qrCountdown" data-seconds="{{ max(0, (int) ($remainingSeconds ?? 900)) }}">15:00</span>
                            </div>
                            <div id="liveOrderStatusText" class="qr-live-status">
                                <strong>Trạng thái thanh toán:</strong> {{ $donHang->trangthai_thanhtoan }}
                            </div>
                        </div>

                        <p id="paymentStatusMessage"></p>

                        <form id="formTestVqrCallback" action="{{ route('vqr.callback.test') }}" method="POST">
                            @csrf
                            <input type="hidden" name="bankAccount" value="{{ $qrInfo['bankAccount'] ?? '' }}">
                            <input type="hidden" name="content" value="{{ $qrInfo['content'] ?? (string) $donHang->madh }}">
                            <input type="hidden" name="amount" value="{{ (string) ((int) round((float) ($qrInfo['amount'] ?? $donHang->tongtien))) }}">
                            <input type="hidden" name="bankCode" value="{{ $qrInfo['bankCode'] ?? '' }}">
                            <input type="hidden" name="orderId" value="{{ (string) $donHang->madh }}">

                            <button type="submit" id="btnTestVqrCallback" class="qr-callback-btn">
                                Test Callback VietQR (SUCCESS)
                            </button>
                        </form>
                    </div>

                    <div class="qr-modal-footer">
                        <a href="{{ route('sanphamIntroduce.index') }}" class="qr-close-btn">
                            Đóng
                        </a>
                    </div>

                </div>
        </div>

        <script>
                        
            document.addEventListener('DOMContentLoaded', function () {

                const panel = document.getElementById('qrPaymentPanel');
                if (!panel) return;

                const statusUrl = "{{ route('khachhang.donhang.trang-thai', ['madh' => $donHang->madh]) }}";
                const initialExpiresIso = "{{ $qrExpiresIso ?? '' }}";
                const fallbackSeconds = Number("{{ max(0, (int) ($remainingSeconds ?? 900)) }}");

                const countdownEl = document.getElementById('qrCountdown');
                const statusTextEl = document.getElementById('liveOrderStatusText');
                const statusMessage = document.getElementById('paymentStatusMessage');
                const testForm = document.getElementById('formTestVqrCallback');
                const testBtn = document.getElementById('btnTestVqrCallback');

                let expiresAt = 0;
                let finished = false;
                let expiredChecked = false;

                if (initialExpiresIso !== '') {
                    expiresAt = new Date(initialExpiresIso).getTime();
                } else {
                    expiresAt = Date.now() + (fallbackSeconds * 1000);
                }

                function countdown() {
                    if (finished || !expiresAt || isNaN(expiresAt)) return;

                    const remainingSec = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
                    const mins = String(Math.floor(remainingSec / 60)).padStart(2, '0');
                    const secs = String(remainingSec % 60).padStart(2, '0');

                    countdownEl.textContent = `${mins}:${secs}`;

                    if (remainingSec === 0 && !expiredChecked) {
                        expiredChecked = true;
                        checkStatus();
                    }
                }

                function checkStatus() {
                    if (finished || statusUrl === '') return;

                    fetch(statusUrl, {
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(res => res.ok ? res.json() : null)
                    .then(data => {
                        if (!data) return;

                        if (data.qr_expires_at) {
                            expiresAt = new Date(data.qr_expires_at).getTime();
                        }

                        if (data.trangthai_thanhtoan === 'DA_THANH_TOAN') {
                            finished = true;
                            statusTextEl.textContent = 'Đã thanh toán thành công!';
                            statusMessage.classList.add('is-hidden');
                            testBtn.classList.add('is-hidden');
                        } else if (data.is_expired || data.trangthai_donhang === 'DA_HUY') {
                            finished = true;
                            countdownEl.textContent = '00:00 (Hết hạn)';
                            statusTextEl.textContent = 'Mã QR đã hết hạn hoặc đơn hàng đã bị hủy.';
                            testBtn.disabled = true;
                        }
                    });
                }

                statusMessage.addEventListener('click', checkStatus);

                testForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    if (finished) return;

                    testBtn.disabled = true;
                    testBtn.textContent = 'Đang gọi test callback...';

                    fetch(testForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': testForm.querySelector('[name="_token"]').value,
                            'Accept': 'application/json'
                        },
                        body: new FormData(testForm)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'SUCCESS') {
                            checkStatus();
                        } else {
                            statusTextEl.textContent = data.message || 'Test callback thất bại.';
                        }
                    })
                    .catch(() => {
                        statusTextEl.textContent = 'Lỗi kết nối khi gọi test callback.';
                    })
                    .finally(() => {
                        if (!finished) {
                            testBtn.disabled = false;
                            testBtn.textContent = 'Test Callback VietQR (SUCCESS)';
                        }
                    });
                });

                countdown();
                setInterval(countdown, 1000);
                checkStatus();
                setInterval(checkStatus, 5000);
            });

        </script>
    @endif
</body>
</html>
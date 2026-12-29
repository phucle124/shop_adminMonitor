<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use JsonException;

class KhachHangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        //    
        return view('KhachHangView.index');
    }

    public function aboutIndex(){
        return view('KhachHangView.about');
    }
    
    public function contactIndex(){
        return view('KhachHangView.contact');
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     //
    // }

    // /**
    //  * Store a newly created resource in storage.
    //  */
    // public function store(Request $request)
    // {
    //     //
    // }

    // /**
    //  * Display the specified resource.
    //  */
    // public function show(KhachHang $khachHang)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(KhachHang $khachHang)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, KhachHang $khachHang)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(KhachHang $khachHang)
    // {
    //     //
    // }

    public function showThanhToan(){

        $donhang = null;
        $donhang = session('don_hang_tam');

        return view('KhachHangView.select_payment',compact('donhang'));
    }

    public function handle_PT_ThanhToan(Request $req){
        if($req->input('pt_thanhtoan') === 'QR')
            return redirect()->route('donhangtmp.preview');

        else if($req->input('pt_thanhtoan') === 'COD') 
            return redirect()->back()->with('error',"Hiện tại chỉ hỗ trợ phương thức [thanh toán qr]");
            
        return redirect()->route('sanphamIntroduce.index')->with('error',"Phương thức thanh toán không hợp lệ");
    }

    public function DonHangTmp(Request $request){

        // Lấy thông tin khách hàng đang lưu trong session hiện tại
        $ma_khach_hang = session('ma_khach_hang'); 
        $ten_khach_hang = session('ten_khach_hang');

        // Kiểm tra xem khách đã đăng nhập/có session thông tin chưa
        if (!$ma_khach_hang) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập trước khi mua hàng!');
        }

        // Gom dữ liệu tạm thời
        $donHangTam = [
            'khach_hang' => [
                'ma_khach_hang' => $ma_khach_hang,
                'ten_khach_hang' => $ten_khach_hang,
            ],
            'san_pham' => [
                'masp' => $request->masp,
                'tensp' => $request->tensp,
                'dongia' => $request->dongia,
                'hinh' => $request->hinh,
                'soluong_mua' => $request->soluong_mua,
                'tongtien' => $request->dongia * $request->soluong_mua,
            ]
        ];

        // Lưu vào Session tạm
        session(['don_hang_tam' => $donHangTam]);

        // Chuyển hướng sang trang chọn phương thức thanh toán (select payment)
        return redirect()->route('payment.show');
    }

    public function xemLaiDonHang(){

        $donhang = session('don_hang_tam');
        if (!$donhang) {
            return redirect()->back()->with('error', 'Không có đơn hàng nào chờ xử lý.');
        }

        return view('KhachHangView.donhangTmp_Preview', compact('donhang'));
    }



    //Hàm chính thức lưu vào Database khi khách bấm "Xác nhận đặt hàng"
    public function xacNhanDatHang(){

        $maKhachHang = (int) session('ma_khach_hang');
        
        if ($maKhachHang <= 0) 
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập trước khi xác nhận đặt hàng!');
        

        $donhangtmp = session('don_hang_tam');
        
        if (!$donhangtmp) 
            return redirect()->route('KhachHang.index')->with('error', 'Không tìm thấy dữ liệu đơn hàng tạm trong phiên làm việc!');
        

        $donhangtmp_KH = $donhangtmp['khach_hang'];
        $donhangtmp_SP = $donhangtmp['san_pham'];

        if ((string) $donhangtmp_KH['ma_khach_hang'] !== (string) $maKhachHang) {
            return redirect()->route('KhachHang.index')->with('error', 'Người dùng không hợp lệ. Bạn không có quyền xác nhận đơn hàng này!');
        }

        $masp       = (int) $donhangtmp_SP['masp'];
        $soLuongMua = (int) $donhangtmp_SP['soluong_mua'];

        if ($masp <= 0 || $soLuongMua <= 0) {
            return redirect()->back()->with('error', 'Dữ liệu sản phẩm hoặc số lượng không hợp lệ.');
        }

        try {
           
            $makhInput    = $maKhachHang;
            $maspInput    = $masp;
            $soluongInput = $soLuongMua;

            $donHang = app(DonHangController::class)->buyNow(
                $makhInput,
                $maspInput,
                $soluongInput
            );

            //Log::info('Kiểm tra donHang type', ['type' => get_debug_type($donHang)]);

            //Lấy ngay đối tượng đơn hàng mới được tạo ra. Vì phần tạo đơn hàng [Mua ngay ] trước đó có cùng scope. Mà đáng lẽ
            // ...phần [$donHang = app(DonHangController::class)->buyNow] phải được cô lập phạm vi xử lý (để trả về đơn hàng trước)
            // if (!$donHang instanceof DonHang) return $donHang;

            $qrInfo = null;
            $qrLink = null;
            $this->layThongTinQrDonHang($donHang, $qrInfo, $qrLink);

            session(['madh_cho_thanh_toan' => $donHang->madh]);
            session()->forget('don_hang_tam');

            $donhang       = $donhangtmp;
            $open_qr_modal = true;          //Flag mở popup (khi có mã qr đổ về FE)


            return view(
                'KhachHangView.donhangTmp_Preview',
                compact('donhang', 'donHang', 'donhangtmp_KH', 'donhangtmp_SP', 'qrInfo', 'qrLink', 'open_qr_modal')
            );
        } catch (\Throwable $e) {
            Log::error('Lỗi tạo đơn hàng trong xacNhanDatHang', [
                'message' => $e->getMessage(),
                'makh'    => $maKhachHang,
                'masp'    => $masp,
            ]);

            return redirect()->back()->with('error', "Lỗi xác nhận đơn hàng");
        }
    }


    //gọi tới route khác để đưa 3 thông tin mã đơn hàng, số tiền, nội dung chuyển khoản
    private function layThongTinQrDonHang(DonHang $donHang, mixed &$qrInfo, ?string &$qrLink): void{
        try {
            $qrResponse = Http::timeout(15)->post(route('vqr.customer.generate'), [
                'orderId' => (string) $donHang->madh,
                'amount'  => (string) (int) round((float) $donHang->tongtien),
                'content' => (string) ($donHang->content ?? ''),
            ]);

            if ($qrResponse->successful()) {
                $qrJson = $qrResponse->json();
                $qrInfo = data_get($qrJson, 'object');
                $qrLink = data_get($qrJson, 'object.qrLink');
            }

            Log::info('VQR generate response', [
                'madh'   => $donHang->madh,
                'status' => $qrResponse->status(),
                'body'   => $qrResponse->json(),
            ]);

            
        } catch (\Throwable $e) {
            Log::warning('Không thể lấy liên kết thanh toán QR cho đơn hàng #' . $donHang->madh, [
                'message' => $e->getMessage(),
            ]);
        }
    }



    public function HuyDatHang()
    {
        //

        if(session()->has('don_hang_tam'))  session()->forget('don_hang_tam');

        return redirect()->route('sanphamIntroduce.index')->with('message', 'Đơn hàng đã hủy. Bạn được chuyển về trang Products');
    }


    public function kiemTraTrangThaiDonHang($madh){

        $maKhachHang = session('ma_khach_hang');
        if (!$maKhachHang) {
            return response()->json(['authenticated' => false], 401);
        }

        $donHang = DonHang::where('madh', (int) $madh)
            ->where('makh', (int) $maKhachHang)
            ->first();

        if (!$donHang) {
            return response()->json(['found' => false], 404);
        }

        $nowVN_TZ = Carbon::now('Asia/Ho_Chi_Minh');
        $isExpired = false;

        if (
            (string) $donHang->trangthai_thanhtoan !== 'DA_THANH_TOAN'
            && !empty($donHang->qr_expires_at)
        ) {
            $expiresAt = Carbon::parse($donHang->qr_expires_at, 'Asia/Ho_Chi_Minh');
            if ($nowVN_TZ->greaterThan($expiresAt)) {
                $isExpired = true;
                if ((string) $donHang->trangthai_donhang !== 'DA_HUY') {
                    DonHang::where('madh', (int) $donHang->madh)->update([
                        'trangthai_donhang' => 'DA_HUY',
                    ]);
                    $donHang->refresh();
                }
            }
        }

        return response()->json([
            'found'               => true,
            'madh'                => (int) $donHang->madh,
            'trangthai_thanhtoan' => $donHang->trangthai_thanhtoan,
            'trangthai_donhang'   => $donHang->trangthai_donhang,
            'paid_at'             => $donHang->paid_at ?? null,
            'qr_expires_at'       => $donHang->qr_expires_at ?? null,
            'is_expired'          => $isExpired,
        ]);
    }

}

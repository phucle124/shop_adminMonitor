<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\LogChiSo;
use App\Models\SanPham;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;

use function Illuminate\Support\now;

class DonHangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(DonHang $donHang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DonHang $donHang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DonHang $donHang)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DonHang $donHang)
    {
        //
    }

    public function buyNow(int $makhInput, int $maspInput, int $soluongInput):DonHang {

        $start = microtime(true);
 
        //Khởi tạo các biến hứng giá trị tham số
        $masp = 0;
        $sl_Mua = 0;
        $maKhachHang = 0;

        //Biến dùng để tính tổng tiền
        $tongtien = 0.0;


    // *Validate trong hàm buyNow này dùng để tránh việc thông tin đơn hàng (mã sp, số lượng) bị thay đổi đột ngột ngay sau khi bấm xác nhận đặt hàng 
        
        //Kiểm tra sản phẩm hợp lệ
        if ($maspInput > 0) $masp = $maspInput; 

        $sp = SanPham::find($masp);
        if (!$sp) throw new \RuntimeException('Không tìm thấy sản phẩm !');
        
        //Kiểm tra input hợp lệ còn lại
        if ($soluongInput > 0) $sl_Mua = $soluongInput;
        if ($makhInput > 0) $maKhachHang = $makhInput;


        if ($maKhachHang < 0) 
            throw new \RuntimeException('Vui lòng đăng nhập trước khi đặt hàng!');
        

        if ($sl_Mua > (int) $sp->soluong_tonkho) 
            throw new \RuntimeException('Sản phẩm không đủ');
        

        // Tổng tiền khách cần thanh toán (không voucher/khuyến mãi => giaban = dongia)
        $tongtien = (float) $sp->dongia * $sl_Mua;


        $donhang = null;

        try {
            $donhang = DB::transaction(function () use ($maKhachHang, $sp, $sl_Mua, $tongtien) {
                

                $donhang = DonHang::create([
                    'makh'                => $maKhachHang,
                    'tongtien'            => $tongtien,
                    'trangthai_donhang'   => 'CHO_XAC_NHAN',
                    'trangthai_thanhtoan' => 'CHUA_THANH_TOAN',
                ]);

                $donhang->chitiet_donhangs()->create([
                    'giaban'      => $sp->dongia,
                    'soluong_mua' => $sl_Mua,
                    'madh'        => $donhang->madh,
                    'masp'        => $sp->masp,
                ]);

                app(LogTrangThaiController::class)->ghiLogTrangThai(
                    (string) $donhang->madh,
                    'DON_HANG',
                    'CHO_XAC_NHAN',
                    'CHUA_THANH_TOAN',
                );

                return $donhang;
            });

            $end = microtime(true);
            $tgianMs = round(($end - $start) * 1000, 2);

            
            app(LogChiSoController::class)->ghiLogChiSo(
                (string) $donhang->madh,
                'TOCDO_XULY_DH',
                (float) $tgianMs,
                'MS',
                '',
            );
        
            session(['madh_vua_tao' => $donhang->madh]);

            return $donhang;

            
        } catch (\Throwable $e) {
            Log::error('Lỗi ghi log chỉ số buyNow: ' . $e->getMessage(), 
            [
                'madh' => $donhang->madh,
            ]);
            throw $e;
        }
    }



}

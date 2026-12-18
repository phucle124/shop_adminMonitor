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

    // public function buyNow(Request $req, int $makhInput, int $maspInput, int $soluongInput) {

    //     $start = microtime(true);
        
       
    //     $masp = 0;
    //     $sl_Mua = 0;
    //     $maKhachHang = 0;
    //     $tongtien = 0.0;


    //     //Nếu Thông tin "đơn hàng" và "chi tiết đơn hàng" => HỢP LỆ thì cập nhật vào biến nội bộ của hàm
    //                                                     //=> KO thì đem đi validate dữ liệu

    // // *Validate trong hàm buyNow này dùng để tránh việc thông tin đơn hàng (mã sp, số lượng) bị thay đổi đột ngột ngay sau khi bấm xác nhận đặt hàng 
    //     if ($maspInput > 0) {
    //         $masp = $maspInput;
    //     } else {
    //         $req->validate([
    //             'masp' => 'required|exists:sanpham,masp',
    //         ]);
    //         $masp = (int) $req->input('masp');
    //     }

    //     $sp = SanPham::find($masp);
    //     if (!$sp) return redirect()->route('sanpham.show')->with('error', 'Không tìm thấy sản phẩm !');
        

    //     if ($soluongInput > 0) $sl_Mua = $soluongInput;
    //     else {
    //         $req->validate([
    //             'soluong_mua' => 'required|integer|min:1|max:' . $sp->soluong_tonkho,
    //         ], [
    //             'soluong_mua.max' => '!!![CẢNH BÁO]: không được mua vượt quá số lượng tồn kho là (' . $sp->soluong_tonkho . ') cái!!!',
    //         ]);
    //         $sl_Mua = (int) $req->input('soluong_mua');
    //     }


    //     if ($makhInput > 0) $maKhachHang = $makhInput;
    //     else {
    //         if ($req->filled('makh')) {
    //             $maKhachHang = (int) $req->input('makh');
    //         } else {
    //             $maKhachHang = (int) session('ma_khach_hang');
    //         }
    //     }

    //     if ($maKhachHang < 0) {
            
    //         return redirect()->route('login')->with('error', 'Vui lòng đăng nhập trước khi đặt hàng!');
    //     }

    //     if ($sl_Mua > (int) $sp->soluong_tonkho) {
            
    //         return back()->with('error', 'Sản phẩm không đủ')->withInput();
    //     }

    //     // Tổng tiền khách cần thanh toán (không voucher/khuyến mãi -> giaban = dongia)
    //     $tongtien = (float) $sp->dongia * $sl_Mua;

    //     try {
    //         $donhang = DB::transaction(function () use ($maKhachHang, $sp, $sl_Mua, $tongtien) {
    //             $donhang = DonHang::create([
    //                 'makh'                => $maKhachHang,
    //                 'tongtien'            => $tongtien,
    //                 'trangthai_donhang'   => 'CHO_XAC_NHAN',
    //                 'trangthai_thanhtoan' => 'CHUA_THANH_TOAN',
    //             ]);

    //             $donhang->chitiet_donhangs()->create([
    //                 'giaban'      => $sp->dongia,
    //                 'soluong_mua' => $sl_Mua,
    //                 'madh'        => $donhang->madh,
    //                 'masp'        => $sp->masp,
    //             ]);

    //             // Ghi log đơn hàng
    //             app(LogTrangThaiController::class)->ghiLogTrangThai(
    //                 (string) $donhang->madh,
    //                 'DON_HANG',
    //                 'CHO_XAC_NHAN',
    //                 'CHUA_THANH_TOAN',
    //             );

    //             return $donhang;
    //         });

    //         $end = microtime(true);

    //         $Tgian_MiliGiay = round(($end-$start)*1000, 2); 

    //         // $maNhom = app(LogChiSo::class)->gomMaNhom((string)$donhang->madh, '');
            
    //         app(LogChiSoController::class)->ghiLogChiSo(
    //             (string) $donhang->madh,
    //             'TOCDO_XULY_DH',
    //             floatval($Tgian_MiliGiay),
    //             'MS',
    //             '',
    //         );

    //         // Lưu madh vừa tạo vào session
    //         session(['madh_vua_tao' => $donhang->madh]);

    //         if ($makhInput > 0 && $maspInput > 0 && $soluongInput > 0) return $donhang;
        
            
    //         return redirect()->route('donhang.confirm', ['madh' => $donhang->madh])
    //             ->with('success', 'Tạo đơn hàng thành công!');
    //     } catch (\Exception $e) {
    //         Log::error('Lỗi buyNow: ' . $e->getMessage());

    //         return back()->with('error', 'Lỗi giao dịch !')->withInput();
    //     }
    // }

    public function buyNow(Request $req, int $makhInput, int $maspInput, int $soluongInput){

        $start = microtime(true);
        $isInternal = ($makhInput > 0 && $maspInput > 0 && $soluongInput > 0);

        $masp = $maspInput;
        if ($masp <= 0) {
            $masp = (int) $req->input('masp', 0);
        }

        $sl_Mua = $soluongInput;
        if ($sl_Mua <= 0) {
            $sl_Mua = (int) $req->input('soluong_mua', 0);
        }

        $maKhachHang = $makhInput;
        if ($maKhachHang <= 0) {
            $maKhachHang = (int) $req->input('makh', session('ma_khach_hang', 0));
        }

        $sp = SanPham::find($masp);
        if (!$sp) {
            if ($isInternal) {
                throw new \RuntimeException('Không tìm thấy sản phẩm !');
            }
            return redirect()->route('sanpham.show')->with('error', 'Không tìm thấy sản phẩm !');
        }

        if ($maKhachHang <= 0) {
            if ($isInternal) {
                throw new \RuntimeException('Vui lòng đăng nhập trước khi đặt hàng!');
            }
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập trước khi đặt hàng!');
        }

        if ($sl_Mua <= 0 || $sl_Mua > (int) $sp->soluong_tonkho) {
            if ($isInternal) {
                throw new \RuntimeException('Số lượng hoặc tồn kho không hợp lệ.');
            }
            return back()->with('error', 'Số lượng hoặc tồn kho không hợp lệ.')->withInput();
        }

        try {
            $donhang = DB::transaction(function () use ($maKhachHang, $sp, $sl_Mua) {
                $donhang = DonHang::create([
                    'makh'                => $maKhachHang,
                    'tongtien'            => (float) $sp->dongia * $sl_Mua,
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

            app(LogChiSoController::class)->ghiLogChiSo(
                (string) $donhang->madh,
                'TOCDO_XULY_DH',
                round((microtime(true) - $start) * 1000, 2),
                'MS',
                '',
            );

            session(['madh_vua_tao' => $donhang->madh]);

            if ($isInternal) {
                return $donhang;
            }

            return redirect()->route('donhang.confirm', ['madh' => $donhang->madh])
                ->with('success', 'Tạo đơn hàng thành công!');
        } catch (\Throwable $e) {
            Log::error('Lỗi buyNow: ' . $e->getMessage());

            if ($isInternal) {
                throw new \RuntimeException($e->getMessage(), 0, $e);
            }

            return back()->with('error', $e->getMessage())->withInput();
        }
    }


}

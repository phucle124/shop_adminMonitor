<?php

namespace App\Http\Controllers;

use App\Models\LogTrangThai;
use App\Models\QuanTriVien;
use Illuminate\Http\Request;

class LogTrangThaiController extends Controller
{

    public function ghiLogTrangThai(string $maDoiTuong,string $loaiDoiTuong = 'DON_HANG', ?string $trangThaiDh = null, ?string $trangThaiTt = null): void {
        LogTrangThai::create([
            'ma_doituong'  => $maDoiTuong,
            'loai_doituong' => $loaiDoiTuong,
            'trangthai_dh' => $trangThaiDh,
            'trangthai_tt' => $trangThaiTt,
        ]);
    }

    public function adminIndex(Request $request){
        
        $loai = $request->input('loai');
        $ma = $request->input('ma');

        $logs = app(QuanTriVienController::class)->dataTheoKhungGio($request, 'log_trangthai');

        if (in_array($loai, ['DON_HANG', 'GIAO_DICH_QR'], true)) {
            $logs->where('loai_doituong', $loai);
        }

        // if ($ma != '') {
        //     $logs->where('ma_doituong', 'like', "%$ma%");
        // }

        $logs = $logs->orderByDesc('created_at')
            ->orderByDesc('malog_tt')
            ->paginate(10)
            ->withQueryString();

        $tongLog = LogTrangThai::count(); //Đếm số record
        $tongDonHang = LogTrangThai::where('loai_doituong', 'DON_HANG')->count(); //Đếm số record loại Đơn hàng
        $tongGiaoDich = LogTrangThai::where('loai_doituong', 'GIAO_DICH_QR')->count(); //Đếm số record loại Giao dịch qr

        // dd([
        //     'url' => $request->fullUrl(),
        //     'query' => $request->query(),
        //     'khunggio' => $request->query('khunggio'),
        // ]);

        return view('AdminView.index', compact(
            'logs',
            'loai',
            'ma',
            'tongLog',
            'tongDonHang',
            'tongGiaoDich'
        ));
    }
}

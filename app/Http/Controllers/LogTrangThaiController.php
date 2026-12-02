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
        $ma   = (string) $request->input('ma');

        $logs = app(QuanTriVienController::class)->dataTheoKhungGio( $request, 'log_trangthai')
            ->when(in_array($loai, ['DON_HANG', 'GIAO_DICH_QR'], true), function ($q) use ($loai) {
                $q->where('loai_doituong', $loai);
            })
            ->when($ma !== '', function ($q) use ($ma) {
                $q->where('ma_doituong', 'like', '%' . $ma . '%');
            })
            ->orderByDesc('created_at')
            ->orderByDesc('malog_tt')
            ->paginate(10)
            ->withQueryString();

        $tongLog      = LogTrangThai::count();
        $tongDonHang  = LogTrangThai::where('loai_doituong', 'DON_HANG')->count();
        $tongGiaoDich = LogTrangThai::where('loai_doituong', 'GIAO_DICH_QR')->count();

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

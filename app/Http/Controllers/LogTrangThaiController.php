<?php

namespace App\Http\Controllers;

use App\Models\LogTrangThai;
use App\Models\QuanTriVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $khunggio = (int) $request->input('khunggio','');
     

        $logs = app(QuanTriVienController::class)->dataTheoKhungGio($request, 'log_trangthai');

        if (in_array($loai, ['DON_HANG', 'GIAO_DICH_QR'], true)) {
            $logs->where('loai_doituong', $loai);
        }

        if ($ma != '')  $logs->where('ma_doituong', 'like', "%$ma%");
        

        $logs = $logs->orderByDesc('created_at')
            ->orderByDesc('malog_tt')
            ->paginate(10)
            ->withQueryString();

        $tongLog = LogTrangThai::count(); //Đếm số record
        $tongDonHang = LogTrangThai::where('loai_doituong', 'DON_HANG')->count(); //Đếm số record loại Đơn hàng
        $tongGiaoDich = LogTrangThai::where('loai_doituong', 'GIAO_DICH_QR')->count(); //Đếm số record loại Giao dịch qr

        Log::info('Filter log_trangthai result', [
            'loai'              => $loai,
            'ma'                => $ma,
            'khunggio'          => $khunggio,
            'count'             => $logs->count(),
            'created_at_list'   => $logs->pluck('created_at')->all(),
            'sample_created_at' => DB::table('log_trangthai')->orderByDesc('malog_tt')->value('created_at'),
        ]);

        return view('AdminView.index', compact(
            'logs',
            'loai',
            'khunggio',
            'ma',
            'tongLog',
            'tongDonHang',
            'tongGiaoDich'
        ));
    }
}

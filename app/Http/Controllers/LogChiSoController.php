<?php

namespace App\Http\Controllers;

use App\Models\LogChiSo;
use Illuminate\Http\Request;

class LogChiSoController extends Controller
{
    public function ghiLogChiSo(string $ma_dichvu, string $loai_chiso, float $giatri, string $donvi, string $ma_nhom){
        return LogChiSo::create([
            'ma_dichvu' => $ma_dichvu,
            'loai_chiso' => $loai_chiso,
            'giatri' => round($giatri, 2),
            'donvi' => $donvi,
            'ma_nhom' => $ma_nhom,
        ]);
    }

    public function capNhatLai_LogChiSo_XuLyDonHang(string $madh, string $loai_chiso,string $maNhom): bool{

        if ($madh === '' || $maNhom === '') return false;

        $recordMoi = LogChiSo::where('loai_chiso',$loai_chiso)->where('ma_dichvu', $madh)->update(['ma_nhom' => $maNhom]);

        if($recordMoi > 0) return true;

        return false;
    }

    public function adminIndex(Request $request){

        $loai     = (string) $request->input('loai', '');
        $ma       = (string) $request->input('ma', '');
        $khunggio = (int) $request->input('khunggio', '');

        

        // Lấy query bảng log_chiso theo khung giờ
        $query = app(QuanTriVienController::class)->dataTheoKhungGio($khunggio, 'log_chiso');

        // Lọc theo loại
        if ($loai !== '') {
            
            $query->where('loai_chiso', $loai);
        }

        // Lọc theo mã
        if ($ma !== '') {
            $query->where('ma_nhom', 'like', "%{$ma}%");
        }

       
        // Lấy 50 bản ghi mới nhất vào sub query (query con/phụ)
        $sub_query = $query->orderByDesc('created_at')->limit(50);

        //Phân trang
        $logs = LogChiSo::query()
            ->fromSub($sub_query, 'sub_logs')   //Khi dùng sub query thì Laravel yêu cầu có dùng bí danh phục vụ cho việc render qua raw SQL
            ->orderBy('created_at')
            ->paginate(10)
            ->withQueryString();

        // Gom nhóm theo ma_nhom
        $nhomLog = $logs->groupBy('ma_nhom');

        $tongLog  = LogChiSo::count();
        $tongNhom = LogChiSo::distinct('ma_nhom')->count('ma_nhom');

        return view('AdminView.log_metric', compact(
            'logs',
            'nhomLog',
            'loai',
            'ma',
            'khunggio',
            'tongLog',
            'tongNhom'
        ));
    }
}

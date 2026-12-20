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

        
        $loai     = $request->input('loai', '');
        $ma       = trim((string) $request->input('ma', ''));
        $khunggio = (int) $request->input('khunggio', 0);

        // lấy query bảng log_chiso theo khung giờ 
        $query = app(QuanTriVienController::class)->dataTheoKhungGio($request, 'log_chiso');

        if ($loai !== '') {
            $query->where('loai_chiso', $loai);
        }

        if ($ma !== '') {
            $query->where(function ($q) use ($ma) {
                $q->where('ma_nhom', 'like', "%{$ma}%")
                    ->orWhere('ma_dichvu', 'like', "%{$ma}%");
            });
        }

        // Lấy 50 record mới nhất
        $logs = $query->orderByDesc('created_at')
            ->orderByDesc('malog_chiso')
            ->limit(50)
            ->get();
        //  Gom nhóm theo ma_nhom
        $groupedLogs = $logs->groupBy('ma_nhom');

        // Tách giá trị số để tính KPI + 60 mẫu gần nhất (đảo chiều cũ -> mới) cho biểu đồ
        $giaTri = [];
        $chartLabels = [];
        $chartValues = [];

        foreach ($logs as $row) {
            if (is_numeric($row->giatri)) {
                $giaTri[] = $row->giatri;
            }
        }

        foreach ($logs->take(60)->reverse() as $row) {
            $chartLabels[] = $row->created_at;
            $chartValues[] = $row->giatri;
        }

        $chartSeries = ['labels' => $chartLabels, 'values' => $chartValues];

        // Tính KPI (giữ nguyên giá trị gốc)
        $n = count($giaTri);
        $sorted = $giaTri;
        sort($sorted);
        $idxP95 = $n ? max(0, min($n - 1, (int) ceil(0.95 * $n) - 1)) : 0;

        $summary = [
            'count' => $n,
            'avg'   => $n ? round(array_sum($giaTri) / $n, 3) : 0,
            'p95'   => $n ? $sorted[$idxP95] : 0,
            'max'   => $n ? max($giaTri) : 0,
        ];

        // 6. Danh sách loại chỉ số cho <select>
        $metricTypes = [];
        $rowsLoai = LogChiSo::select('loai_chiso')
            ->whereNotNull('loai_chiso')
            ->distinct()
            ->get();

        foreach ($rowsLoai as $row) {
            if ($row->loai_chiso !== '') {
                $metricTypes[] = $row->loai_chiso;
            }
        }

        $tongLog  = LogChiSo::count();
        $tongNhom = LogChiSo::whereNotNull('ma_nhom')->distinct('ma_nhom')->count('ma_nhom');

        // 7. Đẩy dữ liệu sang giao diện Blade
        return view('AdminView.log_metric', compact(
            'groupedLogs',
            'loai',
            'ma',
            'khunggio',
            'summary',
            'chartSeries',
            'metricTypes',
            'tongLog',
            'tongNhom'
        ));
    }
}

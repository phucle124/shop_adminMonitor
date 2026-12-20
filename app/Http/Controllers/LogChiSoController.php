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

        $loai = $request->input('loai', '');
        $ma = trim((string) $request->input('ma', ''));
        $khunggio = (int) $request->input('khunggio', 0);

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

        $logs = $query->orderByDesc('created_at')
            ->orderByDesc('malog_chiso')
            ->limit(200)
            ->get();

        $groupedLogs = $logs->groupBy(fn ($item) => $item->ma_nhom ?: 'KHONG_CO_MA_NHOM');

        $values = $logs->pluck('giatri')->map(fn ($v) => (float) $v);
        $count = $values->count();
        $sorted = $values->sort()->values();

        $summary = [
            'count' => $count,
            'avg'   => $count ? round($values->avg(), 3) : 0,
            'p95'   => $count ? round((float) $sorted[(int) ceil(0.95 * $count) - 1], 3) : 0,
            'max'   => $count ? round($values->max(), 3) : 0,
        ];

        $chartSeries = [
            'labels' => $logs->take(60)->reverse()->pluck('created_at')->values()->all(),
            'values' => $logs->take(60)->reverse()->pluck('giatri')->map(fn ($v) => (float) $v)->values()->all(),
        ];

        $metricTypes = LogChiSo::distinct()->pluck('loai_chiso')->filter()->values()->all();
        $tongLog = LogChiSo::count();
        $tongNhom = LogChiSo::whereNotNull('ma_nhom')->distinct('ma_nhom')->count('ma_nhom');

        return view('adminView.log_metric', compact(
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

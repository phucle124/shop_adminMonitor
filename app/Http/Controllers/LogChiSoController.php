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
}

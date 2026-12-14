<?php

namespace App\Http\Controllers;

use App\Models\LogChiSo;
use Illuminate\Http\Request;

class LogChisoController extends Controller
{
    public function ghiLogChiSo(string $ma_dichvu, string $loai_chiso, float $giatri, string $donvi){
        return LogChiSo::create([
            'ma_dichvu' => $ma_dichvu,
            'loai_chiso' => $loai_chiso,
            'giatri' => round($giatri, 2),
            'donvi' => $donvi,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\LogHeThong;
use Cose\BigInteger;
use Illuminate\Http\Request;
use SpomkyLabs\Pki\ASN1\Util\BigInt;

class LogHeThongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $logs = LogHeThong::orderByDesc('created_at')
            ->orderByDesc('malog_hethong')
            ->limit(20)
            ->get();

        return view('AdminView.log_sys', compact('logs'));
    }


    public function ghiLogHeThong_logActKhach(int $ma_log, string $loaiLog, int $makh):LogHeThong{
        $Kq = LogHeThong::create([
            'ma_log' => 'ACT_LOG_'.$ma_log,
            'loai_log'      => $loaiLog,
            'makh' => 'KH_'.$makh,
        ]);

        return $Kq;
    }

    public function ghiLogHeThong_logTrangThai(int $ma_log, string $loaiLog, string $ma_doituong, string $trangthai_dh, string $trangthai_tt):LogHeThong{
        $Kq = LogHeThong::create([
            'ma_log' => 'TT_' . $ma_log,
            'loai_log'      => $loaiLog,
            'ma_doituong'   => $ma_doituong,
            'trangthai_dh' => $trangthai_dh,
            'trangthai_tt' => $trangthai_tt,
        ]);
        return $Kq;
    }

    public function ghiLogHeThong_logChiSo(int $ma_log, string $loaiLog, string $ma_doituong, float $giatri, string $donvi):LogHeThong{
        $Kq = LogHeThong::create([
            'ma_log'        => 'CHISO_'.$ma_log,
            'loai_log'      => $loaiLog,
            'ma_doituong'   => $ma_doituong,
            'thoigian_xuly' => $giatri,
            'donvi'         => $donvi,
        ]);

        return $Kq;
    }
}

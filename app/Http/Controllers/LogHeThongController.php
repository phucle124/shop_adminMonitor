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
    public function index(){

        $sub_query = LogHeThong::orderByDesc('created_at')->limit(50);

        //Phân trang
        $logs = LogHeThong::query()->fromSub($sub_query,'sub_logs')
        ->orderBy('created_at')
        ->paginate(10)->withQueryString();
        

        return view('AdminView.log_sys', compact('logs'));
    }


    public function ghiLogHeThong_logActKhach(int $ma_log, string $loaiLog, int $makh):LogHeThong{
        $Kq = LogHeThong::create([
            'ma_log' => $ma_log,
            'loai_log'      => $loaiLog,
            'makh' => $makh,
        ]);

        return $Kq;
    }

    public function ghiLogHeThong_logTrangThai(int $ma_log, string $loaiLog, string $ma_doituong, string $trangthai_dh, string $trangthai_tt):LogHeThong{
        $Kq = LogHeThong::create([
            'ma_log' => $ma_log,
            'loai_log'      => $loaiLog,
            'ma_doituong'   => $ma_doituong,
            'trangthai_dh' => $trangthai_dh,
            'trangthai_tt' => $trangthai_tt,
        ]);
        return $Kq;
    }

    public function ghiLogHeThong_logChiSo(int $ma_log, string $loaiLog, string $ma_doituong, float $giatri, string $donvi):LogHeThong{
        $Kq = LogHeThong::create([
            'ma_log'        => $ma_log,
            'loai_log'      => $loaiLog,
            'ma_doituong'   => $ma_doituong,
            'thoigian_xuly' => $giatri,
            'donvi'         => $donvi,
        ]);

        return $Kq;
    }
}

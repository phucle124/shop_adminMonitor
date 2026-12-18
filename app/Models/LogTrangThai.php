<?php

namespace App\Models;

use App\Http\Controllers\LogHeThongController;
use Illuminate\Database\Eloquent\Model;
use Override;

class LogTrangThai extends Model
{
    // Tên bảng tương ứng trong DB (nếu khác chuẩn)
    protected $table = 'log_trangthai';

    // Khóa chính của bảng (Mặc định là id)
    protected $primaryKey = 'malog_tt';

    // Các cột cho phép ghi dữ liệu hàng loạt (Mass Assignment)
    protected $fillable = [
        // 'ten_cot',
        'ma_doituong',
        'loai_doituong',
        'trangthai_dh',
        'trangthai_tt',
    ];

   
    protected static function booted(): void{
        static::created(function (LogTrangThai $log_tt){
            $arrEnumMapped = [
                'DON_HANG'     => 'TRANG_THAI_DON_HANG',
                'GIAO_DICH_QR' => 'TRANG_THAI_GIAO_DICH_QR',
            ];

            $loaiLog = $arrEnumMapped[$log_tt->loai_doituong];

            if(!$loaiLog) return;

            // LogHeThong::create([
            //     'ma_log' => 'TT_' . $log_tt->getKey(),
            //     'loai_log'      => $loaiLog,
            //     'ma_doituong'   => $log_tt->ma_doituong,
            //     'trangthai_dh' => $log_tt->trangthai_dh,
            //     'trangthai_tt' => $log_tt->trangthai_tt,
            // ]);

            app(LogHeThongController::class)->ghiLogHeThong_logTrangThai(
                (int) $log_tt->getKey(),
                $loaiLog,
                (string) $log_tt->ma_doituong,
                (string) $log_tt->trangthai_dh,
                (string) $log_tt->trangthai_tt
            );

        });
    }
    

    // Các cột muốn ẩn khi chuyển sang JSON/Array (Mật khẩu, token...)
    protected $hidden = [
        // 'password',
    ];

    // Ép kiểu dữ liệu cho các cột (ví dụ: ngày tháng, boolean, json)
    protected $casts = [
        // 'email_verified_at' => 'datetime',
    ];

    // Bật/Tắt tự động quản lý 2 cột created_at và updated_at
    public $timestamps = true;
}

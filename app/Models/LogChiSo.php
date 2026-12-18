<?php

namespace App\Models;

use App\Http\Controllers\LogHeThongController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LogChiSo extends Model
{
    // Tên bảng tương ứng trong DB (nếu khác chuẩn)
     protected $table = 'log_chiso';

    // Khóa chính của bảng (Mặc định là id)
    protected $primaryKey = 'malog_chiso';

    // Các cột cho phép ghi dữ liệu hàng loạt (Mass Assignment)
    protected $fillable = [
        // 'ten_cot',
        'ma_dichvu',
        'loai_chiso',
        'giatri',
        'donvi',
        'ma_nhom'
    ];

    public function gomMaNhom(?string $madh, ?string $maqr):string{
        if(!$madh && !$maqr) return '';
        return Str::of('DH-{$madh}-QR-{$maqr}')->limit(20);
    }


    protected static function booted(): void{

        static::created(function (LogChiSo $Log_ChiSo) {
            $arrEnumMapped = [
                'TOCDO_XULY_DH'         => 'KHOI_TAO_DON_HANG',
                'RESPONSE_TIME_VQR_API' => 'PHAN_HOI_VIETQR',
            ];

            $loaiLog = $arrEnumMapped[$Log_ChiSo->loai_chiso];

            if (!$loaiLog) {
                return;
            }

            // LogHeThong::create([
            //     'ma_log'        => 'CHISO_' . $Log_ChiSo->getKey(),
            //     'loai_log'      => $loaiLog,
            //     'ma_doituong'   => $Log_ChiSo->ma_dichvu,
            //     'thoigian_xuly' => $Log_ChiSo->giatri,
            //     'donvi'         => $Log_ChiSo->donvi,
            // ]);

            app(LogHeThongController::class)->ghiLogHeThong_logChiSo(
                $Log_ChiSo->getKey(),
                $loaiLog,
                $Log_ChiSo->ma_dichvu,
                $Log_ChiSo->giatri,
                $Log_ChiSo->donvi,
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

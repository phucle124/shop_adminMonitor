<?php

namespace App\Models;

use App\Http\Controllers\LogHeThongController;
use Illuminate\Database\Eloquent\Model;

class LogActivityKhach extends Model
{
    // Tên bảng tương ứng trong DB (nếu khác chuẩn)
    protected $table = 'log_activity_khach';

    // Khóa chính của bảng (Mặc định là id)
    protected $primaryKey = 'malog_act_khach';

    // Các cột cho phép ghi dữ liệu hàng loạt (Mass Assignment)
    protected $fillable = [
        // 'ten_cot',
        'makh',
        'loai_hanhdong',
    ];

    protected static function booted(): void{
        static::created(function (LogActivityKhach $log_act){
            
            $arrEnumMapped = [
                'LOGIN_SUCCESS' => 'KHACH_DANG_NHAP_OK',
                'LOGIN_FAILED' => 'KHACH_DANG_NHAP_FAILED',
            ];

            $loaiLog = $arrEnumMapped[$log_act->loai_hanhdong];

            if(!$loaiLog) return;

            // LogHeThong::create([
            //     'ma_log' => 'ACT_LOG_'.$log_act->getKey(),
            //     'loai_log'      => $loaiLog,
            //     'makh' => (string) ('KH_'.$log_act->makh),
            // ]);

            app(LogHeThongController::class)->ghiLogHeThong_logActKhach(
                $log_act->getKey(),
                $loaiLog,
                $log_act->makh,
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

    public function khachhang(){//Thuộc về 1 khách hàng
        return $this->belongsTo(SanPham::class,'makh','makh');//cột FK 'makh' đang ở bảng logactivitykhach này
    }
}

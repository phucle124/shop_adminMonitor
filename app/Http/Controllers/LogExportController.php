<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogExportController extends Controller
{


    public function export_LogTT(Request $request): StreamedResponse{

        $query = DB::table('log_trangthai')->select([
                'malog_tt',
                'ma_doituong',
                'loai_doituong',
                'trangthai_dh',
                'trangthai_tt',
                'created_at',
                'updated_at',
            ]);

        // Lọc theo loại đối tượng DON_HANG hoặc GIAO_DICH_QR
        if ($request->filled('loai_doituong')) {
            $loai = (string) $request->string('loai_doituong');
            if (in_array($loai, ['DON_HANG', 'GIAO_DICH_QR'], true)) {
                $query->where('loai_doituong', $loai);
            }
        }

        // Lọc theo mã đối tượng (madh hoặc mã tra cứu QR)
        if ($request->filled('ma_doituong')) {
            $ma = (string) $request->string('ma_doituong');
            $query->where('ma_doituong', '=', $ma);
        }


        
        // Lọc theo khoảng ngày (tận dụng index scan đã thêm trong db)

        //Thời điểm cũ nhất
        if ($request->filled('from')) {
            $query->where('created_at', '>=', $request->date('from')->startOfDay());
        }

        //Thời điểm gần đây nhất
        if ($request->filled('to')) {
            $query->where('created_at', '<=', $request->date('to')->endOfDay());
        }

        $fileName = 'log-trangthai-' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            //  hiển thị có dấu (theo tiếng Việt)
            fwrite($handle, "\xEF\xBB\xBF");

            //Các cột table
            fputcsv($handle, [
                'Mã log',
                'Mã đối tượng',
                'Loại đối tượng',
                'Trạng thái đơn hàng',
                'Trạng thái thanh toán',
                'Ngày tạo',
                'Ngày cập nhật',
            ]);

            // In ra 1000 dòng, r in ra tiếp 2000 dòng ... n + 1000 (dòng tiếp theo từ [n + 1] -> [n + 1000])
            foreach ($query->cursor() as $row) {
                fputcsv($handle, [
                    $row->malog_tt,
                    $row->ma_doituong,
                    $row->loai_doituong,
                    $row->trangthai_dh,
                    $row->trangthai_tt,
                    $row->created_at,
                    $row->updated_at,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            //Header đi kèm để gửi về trình duyệt => trình duyệt cho phép tải về máy local
            'Content-Type'  => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'max-age=0, no-cache, must-revalidate, private',
        ]);
    }



    
}
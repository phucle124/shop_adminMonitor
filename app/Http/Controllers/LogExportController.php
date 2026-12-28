<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogExportController extends Controller
{


    public function export_LogTT(): StreamedResponse{

        $query = DB::table('log_trangthai')->select([
                'malog_tt',
                'ma_doituong',
                'loai_doituong',
                'trangthai_dh',
                'trangthai_tt',
                'created_at',
                'updated_at',
            ]);


        $fileName = 'LogTrangThai-' . now()->format('d-m-Y') . '.csv';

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

            // In ra mỗi 1000 dòng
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

    public function export_LogActKhach(): StreamedResponse{

        $query = DB::table('log_activity_khach')->select([
                'malog_act_khach',
                'makh',
                'loai_hanhdong',
                'created_at',
                'updated_at',
            ]);


        $fileName = 'LogActKhach-' . now()->format('d-m-Y') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            //  hiển thị có dấu (theo tiếng Việt)
            fwrite($handle, "\xEF\xBB\xBF");

            //Các cột table
            fputcsv($handle, [
                'Mã log',
                'Mã khách hàng',
                'Loại hành động',
                'Ngày tạo',
                'Ngày cập nhật',
            ]);

            // In ra mỗi 1000 dòng
            foreach ($query->cursor() as $row) {
                fputcsv($handle, [
                    $row->malog_act_khach,
                    $row->makh,
                    $row->loai_hanhdong,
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
<?php

namespace App\Http\Controllers;

use App\Models\QuanTriVien;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuanTriVienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(QuanTriVien $quanTriVien)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuanTriVien $quanTriVien)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, QuanTriVien $quanTriVien)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuanTriVien $quanTriVien)
    {
        //
    }

    public function khungGioTuyChon(int $tgianOptionHrs) : array{

        $tgianNow = Carbon::now('Asia/Ho_Chi_Minh');
        
        $tgianThen = $tgianNow->timestamp - ($tgianOptionHrs * 3600);

        return [
            'from' => Carbon::createFromTimestamp($tgianThen,'Asia/Ho_Chi_Minh'),
            'to' => $tgianNow,
        ];
    }

    public function dataTheoKhungGio(Request $request, $tenTable){

        $dsTable = ['log_trangthai', 'donhang', 'giaodich_qr'];

        //Bật optional 'true' để so sánh tuyệt đối (giá trị và kiểu dữ liệu của param 1 trong array-param 2)
        if (!in_array($tenTable, $dsTable, true)) {
            abort(400);
        }

        $query = DB::table($tenTable);

        $khungGio = $request->integer('khunggio');

        $tgian = [
            'from' =>  null,
            'to' => null,
        ];

        //Bật optional 'true' để so sánh tuyệt đối
        if (in_array($khungGio, [12, 24], true)) {

            $KhungGioSelected = $this->khungGioTuyChon($khungGio);

            $tgian = [
                'from' => $KhungGioSelected['from'],
                'to' =>  $KhungGioSelected['to'],
            ];


            //Ví dụ: cột UserTable.created_at
            $query->whereBetween($tenTable .'.created_at', [$tgian['from'], $tgian['to']]);
        }

        dd([
            'khunggio' => $khungGio = $request->integer('khunggio'),
            'from' => $tgian['from'],
            'to' => $tgian['to'],
            'query_sql_logs' => $query->toSql(),
            'binding' => $query->getBindings(),
        ]);

        return $query;
    }
}

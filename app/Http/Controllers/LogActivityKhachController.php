<?php

namespace App\Http\Controllers;

use App\Models\LogActivityKhach;
use Illuminate\Http\Request;

class LogActivityKhachController extends Controller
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
    public function show(LogActivityKhach $logActivityKhach)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LogActivityKhach $logActivityKhach)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LogActivityKhach $logActivityKhach)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LogActivityKhach $logActivityKhach)
    {
        //
    }

    
    public function ghiLogActKhach(string $makh, ?string $loai_hanhdong = null): void{
        LogActivityKhach::create([
            'makh' => $makh,
            'loai_hanhdong' => $loai_hanhdong,
        ]);
    }


    public function adminIndex(Request $request){
        
        $loai = $request->input('loai');
        $ma   = (string) $request->input('ma');

        $query = LogActivityKhach::query();

        if ($loai === 'LOGIN_SUCCESS' || $loai === 'LOGIN_FAILED') {
            $query->where('loai_hanhdong', $loai);
        }

        if ($ma !== '') {
            $query->where('ma_kh', 'like', "%$ma%");
        }

        // Lấy 50 bản ghi mới nhất vào sub query (query con/phụ)
        $sub_query = (clone $query)->orderByDesc('created_at')->limit(50);

        // Phân trang
        $logs = LogActivityKhach::query()
            ->fromSub($sub_query, 'sub_logs') // Khi dùng sub query thì Laravel yêu cầu có dùng bí danh phục vụ cho việc render qua raw SQL
            ->orderBy('created_at')
            ->paginate(10)
            ->withQueryString();

        $tongLog      = LogActivityKhach::count();
        $tongLoginSuccess  = LogActivityKhach::where('loai_hanhdong', 'LOGIN_SUCCESSS')->count();
        $tongLoginFailed = LogActivityKhach::where('loai_hanhdong', 'LOGIN_FAILED')->count();

        return view('AdminView.log_activity_khach', compact(
            'logs',
            'loai',
            'ma',
            'tongLog',
            'tongLoginSuccess',
            'tongLoginFailed'
        ));
    }


}

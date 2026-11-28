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

        $logs = LogActivityKhach::query()
            ->when(in_array($loai, ['LOGIN_SUCCESS', 'LOGIN_FAILED'], true), function ($q) use ($loai) {
                $q->where('loai_hanhdong', $loai);
            })
            ->when($ma !== '', function ($q) use ($ma) {
                $q->where('ma_kh', 'like', '%' . $ma . '%');
            })
            ->orderByDesc('created_at')
            ->orderByDesc('malog_act_khach')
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

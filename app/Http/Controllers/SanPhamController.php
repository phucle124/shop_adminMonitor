<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use Illuminate\Http\Request;

class SanPhamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){

        return view('KhachHangView.products');
        
    }

    public function indexNormal(){

        //Dùng eager loading
        $dssp1 = SanPham::where('loaisp', 'NORMAL')->get();

        return view('KhachHangView.productNormal', compact('dssp1'));
    }

    public function indexSpecial(){
       
        $dssp2 = SanPham::where('loaisp', 'SPECIAL')->get();
       

        return view('KhachHangView.productSpecial', compact('dssp2'));
    }

    public function indexAI(){
       
        $dssp3 = SanPham::where('loaisp', 'AI')->get();
       

        return view('KhachHangView.productSpecial', compact('dssp3'));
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
    public function show($masp){

        //Get data by id

        $sp = SanPham::where('masp',$masp)->first();
        if(!$sp) return redirect()->back()->with('error','Sản phẩm không tồn tại!');


        return view('KhachHangView.productDetails',compact('sp'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SanPham $sanPham)
    {
        //Trả về View Giao diện edit
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SanPham $sanPham)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SanPham $sanPham)
    {
        //
    }
}

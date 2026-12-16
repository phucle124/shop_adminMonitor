<?php

namespace App\Http\Controllers;

use App\Services\ProvinceService;
use App\Http\Requests\Login_Admin_Request;
use App\Http\Requests\Login_KhachHang_Request;
use App\Http\Requests\RegisterRequest;
use App\Models\KhachHang;
use App\Models\QuanTriVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegister(){
        $provinceService =  app(ProvinceService::class);
        $provinces = $provinceService->getAllProvinces();
        return view('authentications.register', compact('provinces'));
    }


    //Input gom co { request thô + dịch vụ api public Tỉnh/TP }
    public function register(RegisterRequest $registerReq, ProvinceService $provinceService){

        //gọi ra dịch vụ tỉnh/thành phố để lấy ra (tên) và (mã) của tỉnh/thành phố được chọn mà dịch vụ đã hiển thị phía FE
        $province = $provinceService->findProvinceByCode((int) $registerReq->input('province_code'));

        $khachHang = KhachHang::create([
            'hoten'         => (string) $registerReq->input('hoten'),
            'email'         => $registerReq->handleEmail(),
            'sdt'           => $registerReq->handlePhone(),
            'matkhau'       => Hash::make($registerReq->input('matkhau')),
            'gioitinh'      => (string) $registerReq->input('gioitinh'),
            //
            'province_code' => $province['code'],
            'province_name' => $province['name'],
        ]);


        // Khởi tạo session
        $registerReq->session()->regenerate();

        session([
            'ma_khach_hang'  => $khachHang->makh,
            'ten_khach_hang' => $khachHang->hoten,
            'gioi_tinh' =>$khachHang->gioitinh,
        ]);

        return redirect()->route('KhachHang.index')->with('auth_message', 'Đăng ký thành công!');
    }



    public function showLogin_Khach(){
        return view('authentications.loginKhachHang');
    }

    public function login_Khach(Login_KhachHang_Request $loginReq){
        $identifier = $loginReq->identifier;

        if(filter_var($identifier, FILTER_VALIDATE_EMAIL))
            $KH_Info = KhachHang::where('email',$identifier)->first();
        else 
            $KH_Info = KhachHang::where('sdt',$identifier)->first();


        
        if( !$KH_Info || !Hash::check($loginReq->matkhau, $KH_Info->matkhau)){

            app(LogActivityKhachController::class)->ghiLogActKhach(
                $KH_Info->makh,
                'LOGIN_FAILED',
            );

            return back()->withInput($loginReq->only('identifier'))->with('auth_message','Sai thông tin đăng nhập hoặc mật khẩu !');
        }

        $ten_avatar = $KH_Info->hoten;


        //Tạo 1 session 
        $loginReq->session()->regenerate();

        session([
            'ma_khach_hang' => $KH_Info->makh,
            'ten_khach_hang' => $KH_Info->hoten,
            'gioi_tinh' => $KH_Info->gioitinh,
        ]);

        app(LogActivityKhachController::class)->ghiLogActKhach(
                session('ma_khach_hang'),
                'LOGIN_SUCCESS',
        );

        //Chuyển tiếp tới trang mặc định khi Khách hàng đăng nhập/đăng ký thành công
        
        return view('KhachHangView.index',compact('ten_avatar'));

    }

    
    

    public function logout(Request $request){

        $request->session()->forget([
            'ma_khach_hang',
            'ten_khach_hang',
            'gioi_tinh'
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('KhachHang.index') 
            ->with('auth_message', 'Đã đăng xuất.');
    }

    public function showLogin_Admin(){

        if (session()->has('admin_id')) {
            return redirect()->route('Admin.index');
        }

        return view('authentications.loginAdmin');
    }

    public function login_Admin(Request $request){

        $credentials = $request->validate([
            'email'   => ['required', 'email'],
            'matkhau' => ['required', 'string'],
        ], [
            'email.required'   => 'Vui lòng nhập email quản trị viên.',
            'email.email'      => 'Định dạng email không hợp lệ.',
            'matkhau.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $admin = QuanTriVien::where('email',$credentials['email'])->first();

        if (!$admin || !Hash::check($credentials['matkhau'], $admin->matkhau)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email hoặc mật khẩu quản trị viên không đúng.');
        }

        $request->session()->regenerate();

        session([
            'admin_id'    => $admin->maqt,
            'admin_ten'   => $admin->hoten,
            'admin_email' => $admin->email,
        ]);

        return redirect()
            ->route('admin.logtrangthai')
            ->with('success', 'Đăng nhập quản trị viên thành công.');
    }

    public function logout_Admin(Request $request){

        $request->session()->forget([
            'admin_id',
            'admin_ten',
            'admin_email',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Đã đăng xuất khỏi trang quản trị.');
    }
}

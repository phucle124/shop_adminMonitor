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

    public function register(Request $request, ProvinceService $provinceService){

        //  (Viettel, Mobifone, Vinaphone, Vietnamobile, Gmobile, Itelecom)    
        $vnPhoneRegex = '/^(096|097|098|03[2-9]|086|090|093|070|07[6-9]|089|091|094|08[1-5]|088|092|052|056|058|099|059|087)\d{7}$/';

        $validator = Validator::make($request->all(), [
            'hoten'         => ['required', 'string', 'max:120'],
            'identifier'    => ['required', 'string', 'max:150'],
            'matkhau'       => ['required', 'string', 'min:6'],
            'gioitinh'      => ['required', 'in:NAM,NU'],
            'province_code' => ['required', 'integer'],
        ], [
            'hoten.required'         => 'Vui lòng nhập họ và tên.',
            'identifier.required'    => 'Vui lòng nhập email hoặc số điện thoại.',
            'matkhau.required'       => 'Vui lòng nhập mật khẩu.',
            'matkhau.min'           => 'Mật khẩu tối thiểu 6 ký tự.',
            'gioitinh.required'      => 'Vui lòng chọn giới tính.',
            'gioitinh.in'            => 'Giới tính không hợp lệ.',
            'province_code.required' => 'Vui lòng chọn tỉnh/thành phố.',
        ]);

        $validator->after(function ($v) use ($request, $vnPhoneRegex, $provinceService) {


            $identifier = (string) $request->input('identifier');


            $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;

            if (!$isEmail && !preg_match($vnPhoneRegex, $identifier)) {
                $v->errors()->add(
                    'identifier',
                    'Vui lòng nhập email hợp lệ hoặc số điện thoại Việt Nam hợp lệ'
                );
            }

            $provinceCode = (int) $request->input('province_code');
            if ($provinceCode > 0 && !$provinceService->findProvinceByCode($provinceCode)) {
                $v->errors()->add('province_code', 'Tỉnh/thành phố đã chọn không hợp lệ.');
            }
        });


        if ($validator->fails()) {

            return back()->withInput($request->except('matkhau'))->with('auth_message', $validator->errors()->first());

        }

        $identifier = (string) $request->input('identifier');
        $plainPassword = (string) $request->input('matkhau');
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;

        $email = $isEmail ? $identifier : null;
        $sdt = $isEmail ? null : $identifier;

        // Kiểm tra tài khoản đã tồn tại theo đúng loại định danh đã nhập
        $existingUser = KhachHang::where(function ($query) use ($email, $sdt) {
            if ($email !== null) {
                $query->where('email', $email);
            }
            if ($sdt !== null) {
                $query->orWhere('sdt', $sdt);
            }
        })->first();

        if ($existingUser) {
            $message = ($email !== null && $existingUser->email === $email)
                ? 'Email này đã được dùng'
                : 'Số điện thoại này đã được dùng';

            return back()
                ->withInput($request->except('matkhau'))
                ->with('auth_message', $message);
        }

        $province = $provinceService->findProvinceByCode((int) $request->input('province_code'));

        $khachHang = KhachHang::create([
            'hoten'         => (string) $request->input('hoten'),
            'email'         => $email,
            'sdt'           => $sdt,
            'matkhau'       => Hash::make($plainPassword),
            'gioitinh'      => (string) $request->input('gioitinh'),
            'province_code' => $province['code'] ?? null,
            'province_name' => $province['name'] ?? null,
        ]);

        $request->session()->regenerate();
        session([
            'ma_khach_hang'  => $khachHang->makh,
            'ten_khach_hang' => $khachHang->hoten,
        ]);

        return redirect()->route('KhachHang.index')
            ->with('auth_message', 'Đăng ký thành công!');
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

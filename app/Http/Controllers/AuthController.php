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
    public function register(Request $request, ProvinceService $provinceService){

        //  regex sđt Việt Nam    
        $vnPhoneRegex = '/^0?(32|33|34|35|36|37|38|39|52|55|56|58|59|70|76|77|78|79|81|82|83|84|85|86|87|88|89|90|91|92|93|94|96|97|98|99)\d{7}$/';

        $validator = Validator::make($request->all(), [
            'hoten'         => ['required', 'string', 'max:120'],
            'identifier'    => ['required', 'string', 'max:150'],
            'matkhau'       => ['required', 'string', 'min:8'],
            'gioitinh'      => ['required', 'in:NAM,NU'],
            'province_code' => ['required', 'integer'],
        ], [
            'hoten.required'         => 'Vui lòng nhập họ và tên.',
            'identifier.required'    => 'Vui lòng nhập email hoặc số điện thoại.',
            'matkhau.required'       => 'Vui lòng nhập mật khẩu.',
            'matkhau.min'           => 'Mật khẩu tối thiểu 8 ký tự.',
            'gioitinh.required'      => 'Vui lòng chọn giới tính.',
            'province_code.required' => 'Vui lòng chọn tỉnh/thành phố.',
        ]);

        $validator->after(function ($v) use ($request, $vnPhoneRegex) {

            $identifier = (string) $request->input('identifier');

            if(!filter_var($identifier, FILTER_VALIDATE_EMAIL) && !preg_match($vnPhoneRegex, $identifier)){
                $v->errors()->add('identifier',"Vui lòng nhập email hoặc sđt hợp lệ!");
            }
        });

        if ($validator->fails()) {
            return back()->withInput($request->except('matkhau'))->with('auth_message', $validator->errors()->first());
        }

        $identifier = (string) $request->input('identifier');
        $matkhau = (string) $request->input('matkhau');
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;


        $email = null;
        $sdt = null;

        if($isEmail) $email = $identifier;
        else $sdt = $identifier;




        // Lấy ra tài khoản đã tồn tại theo email/sdt

        $existingUser = null;

        if($isEmail){
            // $existingUser  =  TRUE/FALSE
            $existingUser = KhachHang::where('email',$email)->exists();
        }
        else $existingUser = KhachHang::where('sdt',$sdt)->exists();

        //


        //Bắt lỗi dữ liệu đã tồn tại để ngăn người dùng đăng ký
        if ($existingUser) {

            if($email !== null && $existingUser->email === $email) $message = 'Email này đã được dùng';

            else $message = 'Số điện thoại này đã được dùng';

            return back()->withInput($request->except('matkhau'))->with('auth_message', $message);
        }

        //


        //gọi ra dịch vụ tỉnh/thành phố để lấy ra (tên) và (mã) của tỉnh/thành phố được chọn mà dịch vụ đã hiển thị phía FE
        $province = $provinceService->findProvinceByCode((int) $request->input('province_code'));

        $khachHang = KhachHang::create([
            'hoten'         => (string) $request->input('hoten'),
            'email'         => $email,
            'sdt'           => $sdt,
            'matkhau'       => Hash::make($matkhau),
            'gioitinh'      => (string) $request->input('gioitinh'),
            'province_code' => $province['code'],
            'province_name' => $province['name'],
        ]);


        // Khởi tạo session
        $request->session()->regenerate();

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

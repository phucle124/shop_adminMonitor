<?php

namespace App\Http\Requests;

use App\Models\KhachHang;
use App\Services\ProvinceService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Validator;
use Override;

class RegisterRequest extends FormRequest
{

    public const vnPhoneRegex = '/^0?(32|33|34|35|36|37|38|39|52|55|56|58|59|70|76|77|78|79|81|82|83|84|85|86|87|88|89|90|91|92|93|94|96|97|98|99)\d{7}$/';
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        //Validate Tĩnh => Đảm bảo dữ liệu bắt buộc đúng ở mức tối thiểu khi vào input
           //  Đặc biệt => Tránh việc xây dựng quy tắc cồng kềnh, phức tạp ở hàm này
        return [
            'hoten'         => 'required|string|max:120',
            'identifier'    => 'required|string|max:150',
            'matkhau'       => 'required|string|min:8',
            'gioitinh'      => 'required|in:NAM,NU',
            'province_code' => 'required|integer',
        ];
    }

   
    public function messages():array{
        return [
            'hoten.required'         => 'Vui lòng nhập họ và tên.',
            'identifier.required'    => 'Vui lòng nhập email hoặc số điện thoại.',
            'matkhau.required'       => 'Vui lòng nhập mật khẩu.',
            'matkhau.min'           => 'Mật khẩu tối thiểu 8 ký tự.',
            'gioitinh.required'      => 'Vui lòng chọn giới tính.',
            'province_code.required' => 'Vui lòng chọn tỉnh/thành phố.',
        ];
    }




    /* Validate Động => Chỉ chạy sau khi dữ liệu đã đáp ứng được ở hàm rules()
                    => Xử lý các logic phức tạp, phụ thuộc vào ngữ cảnh 
                    hoặc giá trị Động
                    
                    => Xử lý các bài toán kiểm tra chéo (cross-field validation) 
                    hoặc tương tác linh hoạt với Database mà 
                    rules() tĩnh không đáp ứng được */

    public function withValidator(Validator $validator): void{     
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $identifier = $this->input('identifier');
            $matkhau    = $this->input('matkhau');
            $isEmail    = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
            $isVnPhone  = preg_match($this::vnPhoneRegex, $identifier) === 1;

            // Kiểm tra định dạng email hoặc SĐT nhà mạng VN
            if (!$isEmail && !$isVnPhone) {
                $validator->errors()->add('identifier','Email hoặc số điện thoại Việt Nam vừa nhập không hợp lệ');
                return;
            }


            if ($isEmail) {
                $existingUser = KhachHang::where('email', $identifier)->first();
            } else {
                $existingUser = KhachHang::where('sdt', $identifier)->first();
            }


            if ($existingUser) {
                if (!empty($existingUser->matkhau) && Hash::check($matkhau, $existingUser->matkhau))
                    $validator->errors()->add('identifier', 'Tài khoản và mật khẩu này đã tồn tại. Vui lòng đăng nhập!');
                else{
                    if($isEmail)
                        $validator->errors()->add('identifier', 'Email này đã được đăng ký bởi một tài khoản khác.');
                    else 
                        $validator->errors()->add('identifier', 'Số điện thoại này đã được đăng ký bởi một tài khoản khác.');
                }
                return ;   
            }

            //Gọi service Tỉnh/thành phố
            $provinceCode = (int) $this->input('province_code');
            $provinceService = app(ProvinceService::class);


            // Nếu mã tỉnh/thành phố không khớp với service  =>  trả về thông báo lỗi
            if (!$provinceService->findProvinceByCode($provinceCode)) {
                $validator->errors()->add('province_code', 'Tỉnh/thành phố không tồn tại trong hệ thống.');
            }
        });
    }


    // Ghi chú: Cần Gói lại thành component để Dùng cho các dự án sau này
    public function isEmail(): bool{

        $identifier = (string) $this->input('identifier');
        if(filter_var($identifier, FILTER_VALIDATE_EMAIL) === false) return false;
        return true;
    }

    public function isPhone():bool{

        $identifier = (string) $this->input('identifier');
        $isVNPhone = preg_match($this::vnPhoneRegex,$identifier) === 1;
        if(!$isVNPhone) return false;
        return true; 
    }

    public function handleEmail(): ?string{

        $identifier = (string) $this->input('identifier');
        if(!$this->isEmail()) return null;
        return $identifier;
    }

    public function handlePhone(): ?string{

        $identifier = (string) $this->input('identifier');
        if(!$this->isPhone()) return null;
        return $identifier;
    }
}

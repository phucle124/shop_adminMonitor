<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class Login_KhachHang_Request extends FormRequest
{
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
    public function rules(): array
    {
        return [
            //
            'identifier' => 'required|string|max:50',
            'matkhau' => 'required|string|min:8|max:100',
        ];
    }

    public function withValidator(Validator $validator): void{
        $validator->after(function(Validator $validator){

            $raw = $this->input('identifier');
            $identifier = trim($this->input('identifier'));

            //Email
            $validEmail = filter_var($identifier,FILTER_VALIDATE_EMAIL);
            //Số điện thoại( kí tự số bắt đầu sau số 0 => cho giống với regex trong req Đăng ký)
            $validPhone = preg_match('/^0(3|5|7|8|9)\d{8}$/',$identifier);

            if(!$validEmail && !$validPhone){

                dd(compact('raw', 'identifier', 'validEmail', 'validPhone'));

                $validator->errors()->add( 'identifier','Email hoặc Số điện thoại không hợp lệ',);
            
            }
        });
    }
}

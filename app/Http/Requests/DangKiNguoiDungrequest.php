<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DangKiNguoiDungrequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email'                 => "required|email|unique:nguoi_dungs,email",
            'password'              => "required|min:6|max:20",
            'ho_ten'                => "required|min:6|max:50",
            'so_dien_thoai'         => "required|digits:10|unique:nguoi_dungs,so_dien_thoai",
            'can_cuoc_cong_dan'     => "required|digits:13|unique:nguoi_dungs,can_cuoc_cong_dan",
            'confirmPassword'       => "required|same:password|min:6|max:50",

        ];
    }

    public function messages()
    {
        return [
            'email.required'                 => 'Email không được để trống',
            'email.email'                    => 'Email không đúng định dạng',
            'email.unique'                   => 'Email đã tồn tại',
            'password.required'              => 'Mật khẩu không được để trống',
            'password.min'                   => 'Mật khẩu phải có ít nhất 6 ký tự',
            'password.max'                   => 'Mật khẩu không được quá 20 ký tự',
            'ho_ten.required'                => 'Họ tên không được để trống',
            'ho_ten.min'                     => 'Họ tên phải có ít nhất 6 ký tự',
            'ho_ten.max'                     => 'Họ tên không được quá 50 ký tự',
            'so_dien_thoai.required'         => 'Số điện thoại không được để trống',
            'so_dien_thoai.digits'           => 'Số điện thoại phải có 10 chữ số',
            'so_dien_thoai.unique'           => 'Số điện thoại đã tồn tại',
            'can_cuoc_cong_dan.required'     => 'Căn cước công dân không được để trống',
            'can_cuoc_cong_dan.digits'       => 'Căn cước công dân phải có 13 chữ số',
            'can_cuoc_cong_dan.unique'       => 'Căn cước công dân đã tồn tại',
            'confirmPassword.required'       => 'Xác nhận mật khẩu không được để trống',
            'confirmPassword.same'           => 'Xác nhận mật khẩu không đúng',
            'confirmPassword.min'            => 'Xác nhận mật khẩu phải có ít nhất 6 ký tự',
            'confirmPassword.max'            => 'Xác nhận mật khẩu không được quá 50 ký tự',
        ];
    }
}

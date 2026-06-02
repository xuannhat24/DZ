<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class NhanVienRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:nhan_viens,email|min:5|max:255',
            'ho_va_ten' => 'required|string|min:5|max:255',
            'password' => 'required|min:5|max:255',
            'so_dien_thoai' => 'required|string|min:10|max:15',
            'tinh_trang' => 'required|boolean',
            'id_chuc_vu' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'email.unique' => 'Email đã tồn tại',
            'email.min' => 'Email tối thiểu 5 ký tự',
            'email.max' => 'Email tối đa 255 ký tự',

            'ho_va_ten.required' => 'Họ và tên không được để trống',
            'ho_va_ten.min' => 'Họ và tên tối thiểu 5 ký tự',
            'ho_va_ten.max' => 'Họ và tên tối đa 255 ký tự',

            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu tối thiểu 5 ký tự',
            'password.max' => 'Mật khẩu tối đa 255 ký tự',

            'so_dien_thoai.required' => 'Số điện thoại không được để trống',
            'so_dien_thoai.min' => 'Số điện thoại tối thiểu 10 ký tự',
            'so_dien_thoai.max' => 'Số điện thoại tối đa 15 ký tự'
        ];
    }
}
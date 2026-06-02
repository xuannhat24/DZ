<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class KhachHangRequest extends FormRequest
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
            'email' => 'required|email|min:5|max:255',
            'ho_va_ten' => 'required|string|min:5|max:255',
            'so_dien_thoai' => 'required|string|min:10|max:20',
            'tinh_trang' => 'required|boolean'
        ];
    }
    public function messages(): array
    {
        return [
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'email.min' => 'Email tối thiểu 5 ký tự',
            'email.max' => 'Email tối đa 255 ký tự',

            'ho_va_ten.required' => 'Họ và tên không được để trống',
            'ho_va_ten.string' => 'Họ và tên phải là một chuỗi',
            'ho_va_ten.min' => 'Họ và tên phải có ít nhất 5 ký tự',
            'ho_va_ten.max' => 'Họ và tên không được vượt quá 255 ký tự',

            'so_dien_thoai.required' => 'Số điện thoại không được để trống',
            'so_dien_thoai.string' => 'Số điện thoại phải là một chuỗi',
            'so_dien_thoai.min' => 'Số điện thoại phải có ít nhất 10 ký tự',
            'so_dien_thoai.max' => 'Số điện thoại không được vượt quá 20 ký tự',
        ];
    }
}
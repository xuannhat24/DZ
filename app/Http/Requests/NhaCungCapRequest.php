<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NhaCungCapRequest extends FormRequest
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
            'ten_nha_cung_cap' => 'required|string|min:5|max:255',
            'email' => 'required|email|min:5|max:255',
            'nguoilienhe' => 'required|string|min:5|max:255',
            'so_dien_thoai' => 'required|string|min:10|max:20',
            'dia_chi' => 'required|string|min:5|max:255',
            'tinh_trang' => 'required|boolean'
        ];
    }
    public function messages(): array
    {
        return [
            'ten_nha_cung_cap.required' => 'Tên nhà cung cấp không được để trống',
            'ten_nha_cung_cap.string' => 'Tên nhà cung cấp phải là một chuỗi',
            'ten_nha_cung_cap.min' => 'Tên nhà cung cấp phải có ít nhất 5 ký tự',
            'ten_nha_cung_cap.max' => 'Tên nhà cung cấp không được vượt quá 255 ký tự',

            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'email.min' => 'Email tối thiểu 5 ký tự',
            'email.max' => 'Email tối đa 255 ký tự',

            'nguoilienhe.required' => 'Người liên hệ không được để trống',
            'nguoilienhe.string' => 'Người liên hệ phải là một chuỗi',
            'nguoilienhe.min' => 'Người liên hệ phải có ít nhất 5 ký tự',
            'nguoilienhe.max' => 'Người liên hệ không được vượt quá 255 ký tự',

            'so_dien_thoai.required' => 'Số điện thoại không được để trống',
            'so_dien_thoai.string' => 'Số điện thoại phải là một chuỗi',
            'so_dien_thoai.min' => 'Số điện thoại phải có ít nhất 10 ký tự',
            'so_dien_thoai.max' => 'Số điện thoại không được vượt quá 20 ký tự',

            'dia_chi.required' => 'Địa chỉ không được để trống',
            'dia_chi.string' => 'Địa chỉ phải là một chuỗi',
            'dia_chi.min' => 'Địa chỉ phải có ít nhất 5 ký tự',
            'dia_chi.max' => 'Địa chỉ không được vượt quá 255 ký tự',

            'tinh_trang.required' => 'Tình trạng không được để trống',
            'tinh_trang.boolean' => 'Tình trạng phải là true hoặc false'
        ];
    }
}

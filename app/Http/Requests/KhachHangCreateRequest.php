<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhachHangCreateRequest extends FormRequest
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
        // Lấy id khi cập nhật để bỏ qua lỗi unique email
        $id = $this->id ?? null;

        return [
            'ho_va_ten'     => 'required|string|min:5|max:255',
            'email'         => 'required|email|max:255|unique:khach_hangs,email,' . $id,
            'so_dien_thoai' => 'required|string|min:10|max:15',
            'tinh_trang'    => 'required|boolean',
           
        ];
    }

    public function messages(): array
    {
        return [
            'ho_va_ten.required'    => 'Họ và tên không được để trống',
            'ho_va_ten.min'         => 'Họ và tên tối thiểu 5 ký tự',
            'email.required'        => 'Email không được để trống',
            'email.email'           => 'Email không đúng định dạng',
            'email.unique'          => 'Email này đã tồn tại',
            'so_dien_thoai.required'=> 'Số điện thoại không được để trống',
            'so_dien_thoai.min'     => 'Số điện thoại tối thiểu 10 ký tự',
        ];
    }
}

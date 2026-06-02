<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NhanVienCreateRequest extends FormRequest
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
            "ho_va_ten" => "required|string|min:4|max:50",
            "email" => "required|email|unique:nhan_viens,email",
            "so_dien_thoai" => "required|string|digits:10",
            "tinh_trang" => "required|boolean",
            "id_chuc_vu" => "required|exists:chuc_vus,id",
        
        ];
    }
}

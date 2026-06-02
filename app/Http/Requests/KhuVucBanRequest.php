<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class KhuVucBanRequest extends FormRequest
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
            'ten_khu_vuc' => 'required|string|min:1|max:20',
            'mo_ta' => 'nullable|string|min:5|max:255',
        ];
    }
    public function messages(): array
    {
        return [
            'ten_khu_vuc.required' => 'Tên khu vực không được để trống',
            'ten_khu_vuc.string' => 'Tên khu vực phải là một chuỗi',
            'ten_khu_vuc.min' => 'Tên khu vực phải có ít nhất 1 ký tự',
            'ten_khu_vuc.max' => 'Tên khu vực không được vượt quá 20 ký tự',

            'mo_ta.string' => 'Mô tả phải là một chuỗi',
            'mo_ta.min' => 'Mô tả phải có ít nhất 5 ký tự',
            'mo_ta.max' => 'Mô tả không được vượt quá 255 ký tự',
        ];
    }
}

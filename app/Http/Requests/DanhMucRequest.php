<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DanhMucRequest extends FormRequest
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
            'ten_danh_muc' => 'required|string|min:2|max:255',
            'slug_danh_muc' => 'required|string|min:2|max:255',
            'icon_danh_muc' => 'required|string|min:2|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_danh_muc.required' => 'Tên danh mục không được để trống.',
            'ten_danh_muc.string' => 'Tên danh mục phải là một chuỗi.',
            'ten_danh_muc.min' => 'Tên danh mục phải có ít nhất 2 ký tự.',
            'ten_danh_muc.max' => 'Tên danh mục không được vượt quá 255 ký tự.',

            'sulg_danh_muc.required' => 'Slug danh mục không được để trống.',
            'sulg_danh_muc.string' => 'Slug danh mục phải là một chuỗi.',
            'sulg_danh_muc.min' => 'Slug danh mục phải có ít nhất 2 ký tự.',
            'sulg_danh_muc.max' => 'Slug danh mục không được vượt quá 255 ký tự.',
            'icon_danh_muc.string' => 'Icon danh mục phải là một chuỗi.',
            
            'icon_danh_muc.min' => 'Icon danh mục phải có ít nhất 2 ký tự.',
            'icon_danh_muc.max' => 'Icon danh mục không được vượt quá 255 ký tự.',
        ];
    }
}

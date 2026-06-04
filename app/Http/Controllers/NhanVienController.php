<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\NhanVienRequest;
use App\Models\NhanVien;
use App\Models\ChucVu;


class NhanVienController extends Controller
{
    public function getAll()
    { 
        $data = NhanVien::join('chuc_vus', 'nhan_viens.id_chuc_vu', '=', 'chuc_vus.id')
        ->select(
            'nhan_viens.id',
            'nhan_viens.ho_va_ten',
            'nhan_viens.email',
            'nhan_viens.so_dien_thoai',
            'nhan_viens.id_chuc_vu',
            'chuc_vus.ten_chuc_vu',
            'nhan_viens.tinh_trang',
            'chuc_vus.deleted_at as deleted_at_chuc_vu'
        )
        ->get();

    return response()->json([
        'status' => true,
        'data' => $data
    ]);
        
    }
    public function store(Request $request) 
{
    // Validate dữ liệu nếu cần
    $data = $request->all(); // Hoặc $request->validated() nếu dùng FormRequest

    // Truyền một array vào hàm create
    $nhanVien = NhanVien::create($data); 

    return response()->json([
        'status' => true,
        'message' => 'Thêm nhân viên thành công!',
        'data' => $nhanVien
    ], 200);
}
        
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\KhachHangRequest;
use App\Models\KhachHang;

class KhachHangController extends Controller
{
    public function store(KhachHangRequest $request)
    {
      $request->validate([
        'ho_va_ten'     => 'required',
        'email'         => 'required|email',
        'so_dien_thoai' => 'required',
    ]);

    $data = $request->all();

    // Dùng đường dẫn tuyệt đối để Laravel không bao giờ nhận nhầm class nữa
    $data['password'] = \Illuminate\Support\Facades\Hash::make('123456'); 

    \App\Models\KhachHang::create($data); 

    return response()->json([
        'status'  => true,
        'message' => 'Thêm mới khách hàng thành công!'
    ]);

    }
    public function getAll()
    {
        //khach_hangs.id,khach_hangs.ho_va_ten,khach_hangs.email,khach_hangs.so_dien_thoai,khach_hangs.tinh_trang
       $data = KhachHang::select('khach_hangs.id','khach_hangs.ho_va_ten','khach_hangs.email','khach_hangs.so_dien_thoai','khach_hangs.tinh_trang')->get();
        return response()->json([
            'status' => true,
            'data'   => $data
        ]);
    }
    public function getById($id)
    {
        $data = KhachHang::find($id);
        if (!$data) {
            return response()->json([
                'status' => 'false',
                'message' => 'Khách hàng không tồn tại'
            ], 404);
        }
        return response()->json([
            'status' => 'true',
            'data' => $data
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\NhaCungCapRequest;
use App\Models\NhaCungCap;

class NhaCungCapController extends Controller
{
    public function getAll()
    { //khach_hangs.id,khach_hangs.ho_va_ten,khach_hangs.email,khach_hangs.so_dien_thoai,khach_hangs.tinh_trang
       $data = NhaCungCap::select('nha_cung_caps.id','nha_cung_caps.ten_nha_cung_cap','nha_cung_caps.email','nha_cung_caps.nguoi_lien_he','nha_cung_caps.tinh_trang')->get();
        return response()->json([
            'status' => true,
            'data'   => $data
        ]);
}
}
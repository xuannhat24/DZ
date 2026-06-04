<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\NhaCungCapController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\KhuVucBanController;
use App\Http\Controllers\DanhMucController;

Route::post("admin/chuc-vu/create",[ChucVuController::class,'store']);
Route::post("admin/nhan-vien/create",[NhanVienController::class,'store']);
Route::post("admin/nha-cung-cap/create",[NhaCungCapController::class,'store']);
Route::post("admin/khach-hang/create",[KhachHangController::class,'store']);
Route::post("admin/khu-vuc-ban/create",[KhuVucBanController::class,'store']);
Route::post("admin/danh-muc/create",[DanhMucController::class,'store']);
Route::get("admin/khach-hang/get-all",[KhachHangController::class,'getAll']);
Route::get("admin/khach-hang/get-by-id/{id}",[KhachHangController::class,'getById']);
Route::get("admin/chuc-vu/get-open",[ChucVuController::class,'getOpen']);
Route::get("admin/chuc-vu/get-all",[ChucVuController::class,'getAll']);
Route::get("admin/nhan-vien/get-all",[NhanVienController::class,'getAll']);
Route::get("admin/nha-cung-cap/get-all",[NhaCungCapController::class,'getAll']);

Route::delete(
    "admin/chuc-vu/delete/{id}",
    [ChucVuController::class, 'destroy']
);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
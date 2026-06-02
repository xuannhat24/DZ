<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ChucVuCreate;
use App\Models\ChucVu;

class ChucVuController extends Controller
{
    public function getAll()
    { 
        // Return a response indicating success
        $data = ChucVu::select( "chuc_vus.id","chuc_vus.ten_chuc_vu","chuc_vus.tinh_trang","chuc_vus.slug_chuc_vu")
        ->get();
        return response()->json([
            'status' => 'true',
            'data' => $data
        ]);
        
        
    }

     public function getOpen()
    { 
        // Return a response indicating success
        $data = ChucVu::select( "chuc_vus.id","chuc_vus.ten_chuc_vu","chuc_vus.tinh_trang","chuc_vus.slug_chuc_vu")
        ->where('chuc_vus.tinh_trang', 1)
        ->get();
        return response()->json([
            'status' => 'true',
            'data' => $data
        ]);
        
        
    }
   
 

}

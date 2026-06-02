<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\DanhMucRequest;
use App\Models\DanhMuc;

class DanhMucController extends Controller
{
    public function store(DanhMucRequest $request)
    {
        $data = DanhMuc::create($request->validated());
        return response()->json([
            'status' => 'true',
            'data' => $data
        ]);
    }   
}

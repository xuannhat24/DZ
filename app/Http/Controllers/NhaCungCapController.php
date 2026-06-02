<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\NhaCungCapRequest;
use App\Models\NhaCungCap;

class NhaCungCapController extends Controller
{
    public function store(NhaCungCapRequest $request)
    { 
        $data = NhaCungCap::create($request->validated());
        return response()->json([
            'status' => 'true',
            'data' => $data
        ]);
    }
}

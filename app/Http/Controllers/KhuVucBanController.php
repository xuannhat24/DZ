<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\KhuVucBanRequest;
use App\Models\KhuVucBan;

class KhuVucBanController extends Controller
{
    public function store(KhuVucBanRequest $request)
    { 
        $data = KhuVucBan::create($request->validated());
        return response()->json([
            'status' => 'true',
            'data' => $data
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhaCungCap extends Model
{
    protected $table = 'nha_cung_caps';
    
    protected $fillable = [
        'ten_nha_cung_cap', 
        'email', 
        'nguoilienhe', 
        'so_dien_thoai',  
        'dia_chi', 
        'tinh_trang'
        ];
}

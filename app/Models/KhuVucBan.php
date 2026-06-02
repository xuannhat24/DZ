<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhuVucBan extends Model
{
    protected $table = 'khu_vuc_bans';
    
    protected $fillable = [
        'ten_khu_vuc',
        'mo_ta',
    ];
}

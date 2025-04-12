<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NguoiDung extends Model
{
    protected $table = 'nguoi_dungs';

    protected $fillable = [
        'email',
        'password',
        'ho_ten',
        'so_dien_thoai',
        'dia_chi',
        'can_cuoc_cong_dan',
        'anh_dai_dien',
        'tinh_trang',
        'gioi_tinh'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatPhong extends Model
{
    protected $table = 'dat_phongs';

    protected $fillable = [
        'ma_dat_phong',
        'id_khach_hang',
        'so_nguoi_lon',
        'so_tre_em',
        'thanh_tien',
        'thanh_toan'
    ];
}

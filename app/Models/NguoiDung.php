<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class NguoiDung extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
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
        'gioi_tinh',
        'otp',
        'uuid_qr',
    ];
}

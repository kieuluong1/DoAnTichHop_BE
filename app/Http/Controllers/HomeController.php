<?php

namespace App\Http\Controllers;

use App\Models\BaiViet;
use App\Models\LoaiPhong;
use App\Models\Phong;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dataHome()
    {
        $data_phong     = Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
                                ->select('phongs.*', 'loai_phongs.ten_loai_phong')
                                ->inRandomOrder()->take(10)->get();

        $data_bai_viet  = BaiViet::inRandomOrder()->take(10)->get();

        return response()->json([
            'data_phong'    => $data_phong,
            'data_bai_viet' => $data_bai_viet,
        ]);
    }

    public function dataLoaiPhong()
    {
        $data_loai_phong = LoaiPhong::where('tinh_trang', 1)
                                    ->get();

        return response()->json([
            'data' => $data_loai_phong,
        ]);
    }
}

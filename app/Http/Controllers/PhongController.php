<?php

namespace App\Http\Controllers;

use App\Models\ChiTietDichVu;
use App\Models\Phong;
use App\Models\YeuThich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhongController extends Controller
{
    public function getDataDetailPhong($id)
    {
        $user = Auth::guard('sanctum')->user();

        $yeu_thich = YeuThich::where('id_nguoi_dung', $user->id)
                            ->where('id_phong', $id)
                            ->first();

        $phong = Phong::where('phongs.id', $id)
                        ->join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
                        ->select('phongs.*', 'loai_phongs.ten_loai_phong')
                        ->first();

        $list_dich_vu = ChiTietDichVu::where('id_loai_phong', $phong->loai_phong_id)
                                        ->join('dich_vus', 'chi_tiet_dich_vus.id_dich_vu', 'dich_vus.id')
                                        ->select('dich_vus.*')
                                        ->get();
        $phong->yeu_thich = $yeu_thich ? true : false;

        return response()->json([
            'data'          => $phong,
            'list_dich_vu'  => $list_dich_vu,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\NguoiDung;

use Illuminate\Http\Request;

class NguoiDungController extends Controller
{
    public function dangKi(Request $request)
    {
        NguoiDung::create(
            [
                'email'                 => $request->email,
                'password'              => bcrypt($request->password),
                'ho_ten'                => $request->ho_ten,
                'so_dien_thoai'         => $request->so_dien_thoai,
                'can_cuoc_cong_dan'     => $request->can_cuoc_cong_dan,
            ]
        );

        return response()->json([
            'status'    => true,
            'message'   => 'Đăng kí thành công',
        ]);
    }
}

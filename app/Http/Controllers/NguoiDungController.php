<?php

namespace App\Http\Controllers;

use App\Http\Requests\DangKiNguoiDungrequest;
use App\Models\NguoiDung;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class NguoiDungController extends Controller
{
    public function dangKi(DangKiNguoiDungrequest $request)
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

    public function dangNhap(Request $request)
    {
        $check = Auth::guard('nguoi_dung')->attempt([
            'email'     => $request->email,
            'password'  => $request->password,
        ]);

        if($check) { // Có tài khoản và đúng mật khẩu
            $user = Auth::guard('nguoi_dung')->user();
            if($user->tinh_trang == 1) {
                $token = $user->createToken('token')->plainTextToken;
                return response()->json([
                    'status'    => true,
                    'message'   => 'Đăng nhập thành công',
                    'token'     => $token,
                    'user'      => $user,
                ]);
            } else {
                return response()->json([
                    'status'    => false,
                    'message'   => 'Tài khoản đã bị khóa',
                ]);
            }

        } else {
            return response()->json([
                'status'    => false,
                'message'   => 'Tài khoản hoặc mật khẩu không đúng',
            ]);
        }
    }
    public function checkToken()
    {
        $user = Auth::guard('sanctum')->user();
        if($user instanceof \App\Models\NguoiDung) {
            return response()->json([
                'status'    => true,
                'message'   => 'Đã đăng nhập',
                'user'      => $user,
            ]);
        } else {
            return response()->json([
                'status'    => false,
                'message'   => 'chưa đăng nhập',
            ]);
        }
    }

    public function dangNhapGoogle(Request $request)
    {
        // Kiểm tra thử thằng gmail ni đã có hay chưa
        $user = NguoiDung::where('email', $request->email)->first();
        if($user) { // Đã đăng nhập google 1 lần rồi và chỉ return cái token thôi
            // $check = Auth::guard('nguoi_dung')->attempt([
            //     'email'     => $request->email,
            //     'password'  => $request->password,
            // ]);

            if($user->tinh_trang == 1) {
                $token = $user->createToken('token')->plainTextToken;
                return response()->json([
                    'status'    => true,
                    'message'   => 'Đăng nhập thành công',
                    'token'     => $token,
                    'user'      => $user,
                ]);
            } else {
                return response()->json([
                    'status'    => false,
                    'message'   => 'Tài khoản đã bị khóa',
                ]);
            }

        } else {
            $user = NguoiDung::create([
                'email'                 => $request->email,
                'password'              => bcrypt($request->password),
                'ho_ten'                => $request->ho_ten,
                'anh_dai_dien'          => $request->anh_dai_dien,
            ]);

            $token = $user->createToken('token')->plainTextToken;
            return response()->json([
                'status'    => true,
                'message'   => 'Đăng nhập thành công',
                'token'     => $token,
                'user'      => $user,
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\LoaiPhong;
use App\Models\Phong;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function bookingAction(Request $request)
    {
        $data = $request->all();

        $data['ngay_den'] = Carbon::parse($request->thoi_gian)->format('Y-m-d');
        $data['ngay_di']  = Carbon::parse($request->thoi_gian)->format('Y-m-d');

        // Đầu tiên là tìm cái loại phòng mà người dùng chọn xem 1 phòng có thể chứa được
        // bao nhiêu người lớn và trẻ em

        $loai_phong = LoaiPhong::find($request->id_loai_phong);
        // Đoạn này tính theo số người lớn trước
        $so_phong_nguoi_lon = 1;
        $so_phong_tre_em    = 0;
        if($loai_phong->so_nguoi_lon < $request->so_nguoi_lon) {
            $so_phong_nguoi_lon = ceil($request->so_nguoi_lon / $loai_phong->so_nguoi_lon);
        }

        if($loai_phong->so_tre_em < $request->so_tre_em) {
            if($loai_phong->so_tre_em < 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Loại phòng này không có trẻ em'
                ]);
            }
            $so_phong_tre_em = ceil($request->so_tre_em / $loai_phong->so_tre_em);
        }

        $so_phong = max($so_phong_nguoi_lon, $so_phong_tre_em);

        // Đoạn lấy ra số phòng tối đa mà cần dùng
        $list_phong = Phong::where('loai_phong_id', $request->id_loai_phong)
                            ->where('tinh_trang', 1)
                            ->take($so_phong)
                            ->get();

        if(count($list_phong) == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Không có phòng nào trống'
            ]);
        }
        return response()->json([
            'status' => true,
            'data' => $list_phong
        ]);
    }
}

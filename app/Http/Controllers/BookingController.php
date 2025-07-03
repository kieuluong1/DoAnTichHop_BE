<?php

namespace App\Http\Controllers;

use App\Models\ChiTietDatPhong;
use App\Models\DatPhong;
use App\Models\LoaiPhong;
use App\Models\Phong;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function datPhongAction(Request $request)
    {
        $list_phong = $request->list_phong;
        $ngay_den   = Carbon::parse($request->ngay_den)->format('Y-m-d');
        $ngay_di    = Carbon::parse($request->ngay_di)->format('Y-m-d');
        $id_nguoi_dung = Auth::guard('sanctum')->user()->id;

        $check_phong = ChiTietDatPhong::whereIn('id_phong', $list_phong)
                                      ->where(function ($query) use ($ngay_den, $ngay_di) {
                                            $query->whereBetween('ngay_den', [$ngay_den, $ngay_di])
                                                    ->orWhereBetween('ngay_di', [$ngay_den, $ngay_di])
                                                    ->orWhere(function ($query_1) use ($ngay_den, $ngay_di) {
                                                        $query_1->where('ngay_den', '<=', $ngay_den)
                                                                ->where('ngay_di', '>=', $ngay_di);
                                                    });
                                      })
                                      ->join('phongs', 'chi_tiet_dat_phongs.id_phong', 'phongs.id')
                                      ->select('chi_tiet_dat_phongs.*', 'phongs.ten_phong')
                                      ->first();
        if($check_phong) {
            return response()->json([
                'status' => false,
                'message' => 'Phòng '.  $check_phong->ten_phong . ' đã được đặt trong khoảng thời gian này'
            ]);
        }
        $list_phong_data = Phong::whereIn('id', $list_phong)
                                        ->where('tinh_trang', 1)
                                        ->get();

        $dat_phong = DatPhong::create([
            'id_khach_hang' => $id_nguoi_dung,
            'so_nguoi_lon' => $request->so_nguoi_lon,
            'so_tre_em' => $request->so_tre_em,
            'thanh_tien' => 0,
            'thanh_toan' => 0
        ]);

        $ma_dat_phong = 'DZHS' . str_pad($dat_phong->id, 4, '0', STR_PAD_LEFT);
        $dat_phong->ma_dat_phong = $ma_dat_phong;
        $dat_phong->save();

        $tong_tien = 0;
        foreach ($list_phong_data as $phong) {
            $gia_phong = $phong->gia_khuyen_mai > 0 ? $phong->gia_khuyen_mai : $phong->gia_phong;
            ChiTietDatPhong::create([
                'id_phong'      => $phong->id,
                'id_dat_phong'  => $dat_phong->id,
                'ngay_den'      => $ngay_den,
                'ngay_di'       => $ngay_di,
                'gia_phong'     => $request->so_ngay * $gia_phong,
                'id_nguoi_dung' => $id_nguoi_dung
            ]);

            $tong_tien += $request->so_ngay * $gia_phong;
        }

        $dat_phong->thanh_tien = $tong_tien;
        $dat_phong->save();

        return response()->json([
                'status' => true,
                'message' => 'Đặt phòng thành công',
                'data' => [
                    'ma_dat_phong'  => $ma_dat_phong,
                    'thanh_tien'    => $tong_tien,
                ]
            ]);

    }

    public function getDataDatPhongHistory()
    {
        $user = Auth::guard('sanctum')->user();
        $dat_phong = DatPhong::where('dat_phongs.id_khach_hang', $user->id)
                             ->join('chi_tiet_dat_phongs', 'dat_phongs.id', 'chi_tiet_dat_phongs.id_dat_phong')
                             ->select(
                                'dat_phongs.id',
                                'dat_phongs.ma_dat_phong',
                                'dat_phongs.id_khach_hang',
                                'dat_phongs.so_nguoi_lon',
                                'dat_phongs.so_tre_em',
                                'dat_phongs.thanh_tien',
                                'dat_phongs.thanh_toan'
                             )
                             ->groupBy(
                                'dat_phongs.id',
                                'dat_phongs.ma_dat_phong',
                                'dat_phongs.id_khach_hang',
                                'dat_phongs.so_nguoi_lon',
                                'dat_phongs.so_tre_em',
                                'dat_phongs.thanh_tien',
                                'dat_phongs.thanh_toan'
                             )
                             ->get();
        foreach ($dat_phong as $item) {
            $chi_tiet  = ChiTietDatPhong::where('id_dat_phong', $item->id);

            $ngay_den = $chi_tiet->orderBy('ngay_den', 'asc')
                                ->pluck('ngay_den')
                                ->first();

            $ngay_di = $chi_tiet->orderBy('ngay_di', 'desc')
                                ->pluck('ngay_di')
                                ->first();

            $item->ngay_den = Carbon::parse($ngay_den)->format('d/m/Y');
            $item->ngay_di = Carbon::parse($ngay_di)->format('d/m/Y');
            $item->hinh_anh = $chi_tiet->join('phongs', 'chi_tiet_dat_phongs.id_phong', 'phongs.id')
                                        ->pluck('phongs.hinh_anh')
                                        ->first();
        }

        return response()->json([
            'data' => $dat_phong,
        ]);
    }
}

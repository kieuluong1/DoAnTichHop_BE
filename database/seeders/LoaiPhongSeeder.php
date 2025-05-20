<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoaiPhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('loai_phongs')->delete();
        DB::table('loai_phongs')->truncate();
        DB::table('loai_phongs')->insert([
            [
                'ten_loai_phong' => 'Phòng đơn',
                'slug' => 'phong-don',
                'so_luong_giuong' => 1,
                'so_nguoi_lon' => 1,
                'so_tre_em' => 0,
                'tinh_trang' => 1,
            ],
            [
                'ten_loai_phong' => 'Phòng đôi',
                'slug' => 'phong-doi',
                'so_luong_giuong' => 2,
                'so_nguoi_lon' => 2,
                'so_tre_em' => 0,
                'tinh_trang' => 1,
            ],
            [
                'ten_loai_phong' => 'Phòng gia đình',
                'slug' => 'phong-gia-dinh',
                'so_luong_giuong' => 2,
                'so_nguoi_lon' => 4,
                'so_tre_em' => 2,
                'tinh_trang' => 1,
            ],
            [
                'ten_loai_phong' => 'Phòng View Suối',
                'slug' => 'phong-view-suoi',
                'so_luong_giuong' => 2,
                'so_nguoi_lon' => 4,
                'so_tre_em' => 2,
                'tinh_trang' => 1,
            ],
            [
                'ten_loai_phong' => 'Phòng Tân Hôn',
                'slug' => 'phong-tan-hon',
                'so_luong_giuong' => 2,
                'so_nguoi_lon' => 4,
                'so_tre_em' => 2,
                'tinh_trang' => 1,
            ],
        ]);
    }
}

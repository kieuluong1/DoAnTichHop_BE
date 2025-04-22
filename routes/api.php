<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NguoiDungController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/nguoi-dung/dang-ky', [NguoiDungController::class, 'dangKi']);
Route::post('/nguoi-dung/dang-nhap', [NguoiDungController::class, 'dangNhap']);
Route::post('/nguoi-dung/otp', [NguoiDungController::class, 'nhapOtp']);

Route::get('check-token', [NguoiDungController::class, 'checkToken']);

Route::post('/nguoi-dung/dang-nhap-google', [NguoiDungController::class, 'dangNhapGoogle']);

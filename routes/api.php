<?php

use App\Http\Controllers\BaiVietController;
use App\Http\Controllers\BanBeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MBController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NguoiDungController;
use App\Http\Controllers\PhongController;
use App\Http\Controllers\TestController;
use PHPUnit\Event\Code\Test;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/transaction', [MBController::class, 'transaction']);

Route::post('/nguoi-dung/dang-ky', [NguoiDungController::class, 'dangKi']);
Route::post('/nguoi-dung/dang-nhap', [NguoiDungController::class, 'dangNhap']);
Route::post('/nguoi-dung/otp', [NguoiDungController::class, 'nhapOtp']);
Route::post('/nguoi-dung/login-web-qr', [NguoiDungController::class, 'loginQuetQr']);
Route::post('/nguoi-dung/get-uuid-token', [NguoiDungController::class, 'getUuidToken']);

Route::get('/check-token', [NguoiDungController::class, 'checkToken']);

Route::post('/nguoi-dung/dang-nhap-google', [NguoiDungController::class, 'dangNhapGoogle']);

Route::get('/tao-mo-ta-phong/{loai_phong}', [TestController::class, 'taoMoTaPhong']);

Route::get('/data-home', [HomeController::class, 'dataHome']);
Route::get('/loai-phong', [HomeController::class, 'dataLoaiPhong']);
Route::get('/data-detail-phong/{id}', [PhongController::class, 'getDataDetailPhong']);

//Bài viết detail
Route::get('/bai-viet-detail/{id}', [BaiVietController::class, 'getBaiVietDetail']);

// Nguoi dung
Route::post('/nguoi-dung/yeu-thich', [NguoiDungController::class, 'yeuThichAction']);
Route::get('/nguoi-dung/yeu-thich', [NguoiDungController::class, 'getDataYeuThich']);

Route::post('/nguoi-dung/update', [NguoiDungController::class, 'nguoiDungUpdate']);
Route::post('/phong/booking', [BookingController::class, 'bookingAction']);
Route::post('/dat-phong/store', [BookingController::class, 'datPhongAction']);
Route::get('/dat-phong/history', [BookingController::class, 'getDataDatPhongHistory']);

Route::post('/send-message', [ChatController::class, 'sendMessage']);

Route::get('/nguoi-dung/ban-be', [BanBeController::class, 'getDataBanBe']);
Route::post('/nguoi-dung/ket-ban', [BanBeController::class, 'actionKetBan']);
Route::post('/nguoi-dung/chap-nhan-ket-ban', [BanBeController::class, 'actionChapNhanKetBan']);
Route::post('/nguoi-dung/huy-ket-ban', [BanBeController::class, 'actionHuyKetBan']);

Route::get('/nguoi-dung/chat/{id_ban_be}', [BanBeController::class, 'getDataChatBanBe']);
Route::post('/nguoi-dung/action-chat', [BanBeController::class, 'actionChatBanBe']);
Route::get('/nguoi-dung/list-message', [BanBeController::class, 'listMessageBanBe']);

Route::post('/tu-van-ai', [ChatController::class, 'tuVanAi']);
Route::get('/tu-van-ai/history', [ChatController::class, 'getLichSuChat']);


Route::post('/test', [TestController::class, 'testAction']);


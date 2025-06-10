<?php

use App\Http\Controllers\NguoiDungController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('qr_scan');
});
Route::get('/home', [NguoiDungController::class, 'homeIndex']);
Route::get('/message/{id}', [NguoiDungController::class, 'messageIndex']);
// Route::get('/', function () {
//     return view('send_otp');
// });

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Kecamatan;
use App\Models\DesaKelurahan;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/kecamatan', function (Request $request) {
    return Kecamatan::where('kabupaten_kota_id', $request->kabupaten_id)->get();
});

Route::get('/desa_kelurahan', function (Request $request) {
    return DesaKelurahan::where('kecamatan_id', $request->kecamatan_id)->get();
});

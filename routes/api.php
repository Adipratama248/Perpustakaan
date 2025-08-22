<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\http\Controllers\SiswaController;
Route::middleware('auth:api')->group(function () {
Route::post('/createsiswa',[SiswaController::class,'createsiswa']);
Route::get('/getsiswa',[SiswaController::class,'getsiswa']);
Route::get('/getsiswa/{id}', [SiswaController::class, 'show']);
Route::put('/updatesiswa/{id}', [SiswaController::class,'updatesiswa']);
Route::delete('/deletesiswa/{id}', [SiswaController::class,'deletsiswa']);
});


use App\http\Controllers\KelasController;
Route::post('/createkelas',[KelasController::class,'createkelas']);
Route::get('/getkelas',[KelasController::class,'getkelas']);

use App\Http\Controllers\BukuController;
Route::middleware('auth:api')->group(function () {
Route::post('/createbuku',[BukuController::class,'createbuku']);
Route::delete('/deletebuku/{id}', [BukuController::class,'deletebuku']);
Route::put('/updatebuku/{id}', [BukuController::class,'updatebuku']);
Route::get('/getbuku/{id}',[BukuController::class,'show']);
Route::get('/getbuku',[BukuController::class,'index']);
});

use App\http\Controllers\peminjamanController;
Route::middleware('auth:api')->group(function () {
route::post('/pinjam',[peminjamanController::class,'P1']);
Route::get('/list-pinjam',[peminjamanController::class,'G1']);
});

use App\http\Controllers\pengembalianController;
Route::middleware('auth:api')->put('/kembali/{id}',[pengembalianController::class,'K1']);
route::get('/list-kembali',[pengembalianController::class,'G2']);


use App\http\Controllers\rbController;
route::post('/pinjam-rb',[rbController::class,'p1']);
route::get('/list-rb',[rbController::class,'gr1']);
route::get('/list-rb/{id}',[rbController::class,'s1']);
route::put('/edit-rb/{id}',[rbController::class,'up1']);
route::delete('/hapus-rb/{id}',[rbController::class,'d1']);

// Route::post('/register', App\Http\Controllers\Api\RegisterController::class);

Route::post('/login', App\Http\Controllers\Api\LoginController::class)->name('login');

Route::post('/logout', App\Http\Controllers\Api\LogoutController::class)->name('logout');

Route::middleware('auth:api')->
get('/user', function (Request $request) {return $request->user();});

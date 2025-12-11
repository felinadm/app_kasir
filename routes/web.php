<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JenisBarangController;


// HALAMAN LOGIN
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login-proses', [LoginController::class, 'login_proses'])->name('login-proses');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// LIST MENU UNTUK LEVEL ADMIN
Route::group(['role' => 'admin', 'middleware' => ['auth'], 'as' => 'admin'], function() {
    // HALAMAN DASHBOARD
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

//HALAMAN DATA BARANG
Route::get('/jenis-barang',[JenisBarangController::class,'index']);//read
Route::post('/jenis-barang/store',[JenisBarangController::class,'store']);//form tambah
Route::post('/jenis-barang/update/{id}',[JenisBarangController::class,'update']);//simpan
Route::get('/jenis-barang/destroy/{id}',[JenisBarangController::class,'destroy']);//edit

//HALAMAN DATA USER
Route::get('/user',[UserController::class,'index']);//read
Route::get('/user/create',[UserController::class,'create']);//form tambah
Route::post('/user/store',[UserController::class,'store']);//simpan
Route::get('/user/edit/{id}',[UserController::class,'edit']);//edit
Route::post('/user/update/{id}',[UserController::class,'update']);//update
Route::get('/user/destroy/{id}',[UserController::class,'destroy']);//delete
});

// LIST MENU UNTUK LEVEL KASIR
Route::group(['role' => 'kasir', 'middleware' => ['auth'], 'as' => 'kasir'], function() {

    // HALAMAN DASHBOARD
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
});







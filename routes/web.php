<?php
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// BAGIAN ARIEF
Route::get('/pengajar/{param1}', [pengajarController::class, 'show']);
Route::get('/pengajar', [pengajarController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo cewekkkk';
});

Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: ' . $param1;
});

Route::get('/mahasiswa', function () {
    return 'Halo Mahasiswa';
})->name('mahasiswa.show');

Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::post('login/signup', [HomeController::class, 'signup'])->name('home.signup');

use App\Http\Controllers\AuthController;

Route::get('/auth', [AuthController::class, 'index'])->name('auth');
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/go/{tujuan}', [HomeController::class, 'redirectTo'])->name('go');

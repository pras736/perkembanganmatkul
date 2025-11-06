<?php
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

Route::get('/pengajar/{param1}', [pengajarController::class, 'show']);
Route::get('/pengajar', [pengajarController::class, 'index']);
Route::get('pelanggan', [PelangganController::class, 'index'])->name('pelanggan.list');
Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
route::post('pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');

use App\Http\Controllers\MatakuliahController;

use App\Http\Controllers\GuruController;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;

Route::get('/', [HomeController::class, 'signup'])->name('home.index');
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::post('/store', [HomeController::class, 'store'])->name('home.store');

Route::get('/pegawai', [PegawaiController::class, 'index']);

Route::get('/home',[HomeController::class,'index']);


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


Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});


Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: '.$param1;
});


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

Route::get('/matakuliah/show/{param1?}', [MatakuliahController::class, 'show']);

Route::get('/guru/edit/{param1?}', [GuruController::class, 'edit']);

Route::post('/signup', [HomeController::class, 'signup'])->name('home.signup');
Route::get('/pendaftaran/show/{param1?}', [GuruController::class, 'show']);
route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Simple route to render admin dashboard view (useful for testing without a controller)
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');
Route::get('pelanggan/edit/{param1}', [PelangganController :: class, 'edit'])->name('pelanggan.edit');
Route::post('pelanggan/update', [PelangganController :: class, 'update'])->name('pelanggan.update');
Route::get('pelanggan/destroy/{param1}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

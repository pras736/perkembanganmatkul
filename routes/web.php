<?php
<<<<<<< HEAD
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// BAGIAN ARIEF
Route::get('/pengajar/{param1}', [pengajarController::class, 'show']);
Route::get('/pengajar', [pengajarController::class, 'index']);
=======

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MahasiswaController;

use App\Http\Controllers\MatakuliahController;

use App\Http\Controllers\GuruController;

use App\Http\Controllers\Controller;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\DashboardController;

Route::get('/', [HomeController::class, 'signup'])->name('home.index');
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::post('/store', [HomeController::class, 'store'])->name('home.store');

Route::get('/pegawai', [PegawaiController::class, 'index']);

Route::get('/home',[HomeController::class,'index']);
>>>>>>> d52c8a6 (commit modul tempaltes)

Route::get('/', function () {
    return view('welcome');
});

<<<<<<< HEAD
Route::get('/halo', function () {
    return 'Halo cewekkkk';
});

Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: ' . $param1;
});

=======
>>>>>>> d52c8a6 (commit modul tempaltes)
Route::get('/mahasiswa', function () {
    return 'Halo Mahasiswa';
})->name('mahasiswa.show');

<<<<<<< HEAD
=======
Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});


Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: '.$param1;
});

>>>>>>> d52c8a6 (commit modul tempaltes)
Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/about', function () {
    return view('halaman-about');
});

<<<<<<< HEAD
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::post('login/signup', [HomeController::class, 'signup'])->name('home.signup');

use App\Http\Controllers\AuthController;

Route::get('/auth', [AuthController::class, 'index'])->name('auth');
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/go/{tujuan}', [HomeController::class, 'redirectTo'])->name('go');
=======
Route::get('/matakuliah/show/{param1?}', [MatakuliahController::class, 'show']);

Route::get('/guru/edit/{param1?}', [GuruController::class, 'edit']);

Route::post('/signup', [HomeController::class, 'signup'])->name('home.signup');
Route::get('/pendaftaran/show/{param1?}', [GuruController::class, 'show']);
route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Simple route to render admin dashboard view (useful for testing without a controller)
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');
>>>>>>> d52c8a6 (commit modul tempaltes)

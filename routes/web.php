<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\UserController;

use App\Http\Controllers\PegawaiController;

use App\Http\Controllers\QuestionController;

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PelangganController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});

Route::get('nama{param1}', function ($param1) {
    return 'Nama saya: '.$param1;
});
Route::get('/nim/{param1?}', function ($param1 = '') {
    return 'NIM saya: '.$param1;
});

Route::get('/mahasiswa/{param1?}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');

Route::get('/about', function () {
    return view('halaman-about');
});
Route::get('/pengguna', function () {
    return "Nama ak fudhla";
});
Route::get('/home', [HomeController::class, 'index']);
Route::get('/diriku', [PegawaiController::class, 'index']);

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('checkislogin');

Route::resource('pelanggan', PelangganController::class)->names('pelanggan');



// Halaman login
Route::get('/login', [AuthController::class, 'index'])->name('login');

// Proses login (POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Proses logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['chcekrole:Super Admin']], function () {
    Route::get('user', [UserController::class,'index'])->name('user.list');
    Route::resource('user', UserController::class);
});


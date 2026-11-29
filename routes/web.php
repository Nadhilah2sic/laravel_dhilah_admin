<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::get('/mahasiswa', function () {
    return 'Hallo Mahasiswa';
});

Route::get('/pcr', function () {
    return 'Aku mahasiswa politeknik caltex riau';
});

Route::get('/mahasiswa/detail', function () {
    return '<h1>selamat datang</h1><h2>INI ADALAH DETAIL MAHASISWA</h2>';
});

Route::get('/mahasiswa/profil', function () {
    return '<h1>selamat datang</h1><h2>INI ADALAH PROFIL MAHASISWA</h2>';
});

Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/home', [HomeController::class, 'index']);

Route::post('question/store', [QuestionController::class, 'store'])
		->name('question.store');

Route::get('/question', [QuestionController::class, 'index'])
		->name('question.index');


Route::get('/dashboard', [DashboardController::class, 'index'])
		->name('dashboard.index');

Route::resource('pelanggan', PelangganController::class);

// Login admin
Route::get('/admin/masuk', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/masuk', [AdminAuthController::class, 'login'])->name('admin.login.store');
Route::post('/admin/keluar', [AdminAuthController::class, 'logout'])->name('admin.logout');

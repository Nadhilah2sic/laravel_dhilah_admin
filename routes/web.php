<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GUEST - halaman publik (tanpa login)
|--------------------------------------------------------------------------
| Data dokter yang dikelola admin (tambah / ubah / hapus) tampil di sini:
| beranda menampilkan 3 dokter aktif, "Jadwal Dokter" menampilkan semuanya.
*/
// Beranda untuk tamu. Yang sudah login dialihkan ke dashboardnya.
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal-dokter', [HomeController::class, 'schedule'])->name('schedule');
Route::get('/home', fn () => redirect()->route('home'));

/*
|--------------------------------------------------------------------------
| Daftar pemilik hewan & login (satu halaman untuk pelanggan dan admin)
|--------------------------------------------------------------------------
*/
Route::middleware('guest:web,admin')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');

    // Masuk dengan Google (akun pelanggan)
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

    // Lupa kata sandi (akun pelanggan)
    Route::get('/lupa-sandi', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/atur-sandi/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/atur-sandi', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| PEMILIK HEWAN - wajib login sebagai pemilik
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', OwnerDashboardController::class)->name('dashboard');

    // Data hewan: tambah, ubah, hapus
    Route::get('/hewan', [PetController::class, 'index'])->name('pets.index');
    Route::post('/hewan', [PetController::class, 'store'])->name('pets.store');
    Route::get('/hewan/{pet}/ubah', [PetController::class, 'edit'])->name('pets.edit');
    Route::put('/hewan/{pet}', [PetController::class, 'update'])->name('pets.update');
    Route::delete('/hewan/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');

    // Booking 3 langkah (rute statis harus di atas rute {booking})
    Route::get('/booking/baru', [BookingController::class, 'createPet'])->name('booking.create');
    Route::post('/booking/baru', [BookingController::class, 'storePet'])->name('booking.store-pet');
    Route::get('/booking/jadwal', [BookingController::class, 'schedule'])->name('booking.schedule');
    Route::post('/booking/jadwal', [BookingController::class, 'storeSchedule'])->name('booking.store-schedule');
    Route::get('/booking/slot', [BookingController::class, 'slots'])->name('booking.slots');
    Route::get('/booking/konfirmasi', [BookingController::class, 'confirm'])->name('booking.confirm');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/riwayat', [BookingController::class, 'history'])->name('booking.history');

    // Detail, ubah, batalkan, hapus booking
    Route::get('/booking/{booking}/berhasil', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/booking/{booking}/ubah', [BookingController::class, 'edit'])->name('booking.edit');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::put('/booking/{booking}', [BookingController::class, 'update'])->name('booking.update');
    Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');

    // Penilaian dokter
    Route::get('/booking/{booking}/nilai', [RatingController::class, 'create'])->name('rating.create');
    Route::post('/booking/{booking}/nilai', [RatingController::class, 'store'])->name('rating.store');
    Route::get('/booking/{booking}/terima-kasih', [RatingController::class, 'thanks'])->name('rating.thanks');
});

/*
|--------------------------------------------------------------------------
| ADMIN KLINIK - /admin
|--------------------------------------------------------------------------
| Login admin lewat /masuk (alamat lama /admin/masuk dialihkan); semua halaman
| wajib login sebagai admin (middleware auth:admin, tabel admins di database admin).
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('masuk', '/masuk')->name('login');
    Route::post('keluar', [Admin\AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Kelola jadwal praktik dokter (halaman setelah dashboard)
        Route::get('jadwal', [Admin\ScheduleController::class, 'index'])->name('schedules.index');
        Route::get('jadwal/tambah', [Admin\ScheduleController::class, 'create'])->name('schedules.create');
        Route::post('jadwal', [Admin\ScheduleController::class, 'store'])->name('schedules.store');
        Route::delete('jadwal/{schedule}', [Admin\ScheduleController::class, 'destroy'])->name('schedules.destroy');

        // CRUD dokter + jadwal praktik (hasilnya tampil di halaman Guest)
        Route::get('dokter', [Admin\DoctorController::class, 'index'])->name('doctors.index');
        Route::get('dokter/tambah', [Admin\DoctorController::class, 'create'])->name('doctors.create');
        Route::post('dokter', [Admin\DoctorController::class, 'store'])->name('doctors.store');
        Route::get('dokter/{doctor}/ubah', [Admin\DoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('dokter/{doctor}', [Admin\DoctorController::class, 'update'])->name('doctors.update');
        Route::delete('dokter/{doctor}', [Admin\DoctorController::class, 'destroy'])->name('doctors.destroy');

        // CRUD booking (rute statis harus di atas rute {booking})
        Route::get('booking', [Admin\BookingController::class, 'index'])->name('bookings.index');
        Route::get('booking/tambah', [Admin\BookingController::class, 'create'])->name('bookings.create');
        Route::get('booking/slot', [Admin\BookingController::class, 'slots'])->name('bookings.slots');
        Route::post('booking', [Admin\BookingController::class, 'store'])->name('bookings.store');
        Route::get('booking/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
        Route::get('booking/{booking}/ubah', [Admin\BookingController::class, 'edit'])->name('bookings.edit');
        Route::put('booking/{booking}', [Admin\BookingController::class, 'update'])->name('bookings.update');
        Route::delete('booking/{booking}', [Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
        Route::post('booking/{booking}/setujui', [Admin\BookingController::class, 'approve'])->name('bookings.approve');
        Route::post('booking/{booking}/tolak', [Admin\BookingController::class, 'reject'])->name('bookings.reject');
        Route::post('booking/{booking}/selesai', [Admin\BookingController::class, 'complete'])->name('bookings.complete');

        Route::get('verifikasi', [Admin\VerificationController::class, 'index'])->name('verification');
        Route::get('antrean', [Admin\QueueController::class, 'index'])->name('queue');
        Route::get('rating', [Admin\RatingController::class, 'index'])->name('ratings');
        Route::get('laporan', [Admin\ReportController::class, 'index'])->name('reports');
        Route::get('laporan/unduh', [Admin\ReportController::class, 'export'])->name('reports.export');
    });
});

// Tampilan dashboard admin versi statis (desain). Namanya dipertahankan karena
// masih dipakai oleh view admin/klinik/dashboard dan config/admin_menu.php.
Route::get('/admin/ringkasan', [DashboardController::class, 'index'])
    ->middleware('auth:admin')
    ->name('dashboard.index');

/*
|--------------------------------------------------------------------------
| Sisa rute praktikum (tidak terkait klinik)
|--------------------------------------------------------------------------
*/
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

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/question', [QuestionController::class, 'index'])
    ->name('question.index');

// Modul praktikum (menu sidebar "Pelanggan" & "User" di config/admin_menu.php).
// Hanya admin yang boleh membuka, karena mengelola data akun & pelanggan.
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('user', UserController::class);
});

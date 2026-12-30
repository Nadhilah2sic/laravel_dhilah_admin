# KHP Vet — Aplikasi ADMIN · port 8001

Panel admin klinik: dashboard, jadwal & data dokter, verifikasi/CRUD booking, antrean, rating, laporan.
`/` menampilkan halaman guest; login di `/masuk`. Situs pelanggan ada di project `laravel-nadhilah` (port 8000).

## Syarat
PHP 8.4.1+ (dibutuhkan Symfony 8 di folder vendor), MySQL, Node.js.

## Menjalankan
```
php artisan migrate                        # database khp_vet yang sama dengan project pelanggan
php artisan db:seed --class=AdminSeeder    # akun admin: admin@khpvet.test / password (segera ganti)
php artisan db:seed --class=DoctorSeeder   # dokter contoh (opsional)
npm install && npm run build               # wajib: style sidebar/topbar admin baru ikut terbuild
php artisan serve --port=8001
```

## API untuk aplikasi Pengguna
- `GET  /api/test`      → cek koneksi
- `POST /api/bookings`  → menerima booking dari Pengguna (kode yang sudah ada tidak diduplikasi)
Isi `ADMIN_API_TOKEN` di `.env` (dan di `.env` Pengguna) bila ingin API wajib memakai Bearer token.

## Penting
`SESSION_COOKIE=khp_admin_session` dan `APP_URL=http://localhost:8001` sengaja berbeda dari project pelanggan.
Halaman `/pelanggan` dan `/user` (modul praktikum) kini hanya bisa dibuka admin yang sudah login.

## Login (satu halaman)
Pelanggan dan admin sama-sama masuk lewat `/masuk`. Sistem mengenali jenis akunnya:
admin ke `/admin`, pelanggan ke `/dashboard`.

## Lupa kata sandi
Admin (kata sandi `admin@khpvet.test` disetel ulang ke `password`):
```
php artisan db:seed --class=AdminSeeder
```
Bila muncul error database/tabel `admins` belum ada, buat database `khp_vet_admin`, lalu jalankan
`php artisan migrate --database=admin --path=database/migrations/admin` dan ulangi perintah di atas.

Pelanggan (ganti email dan kata sandi barunya):
```
php artisan tinker
\App\Models\User::where('email', 'email@pelanggan.com')->first()->update(['password' => 'sandibaru123']);
```

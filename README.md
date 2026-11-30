# KHP Vet — Sistem Booking Klinik Hewan

Aplikasi web booking klinik hewan (Laravel 13 + Blade + Tailwind CSS 4 + MySQL), dibuat mengikuti desain
"Pemilik desktop": beranda, registrasi, login, dashboard, form booking 3 langkah, detail booking,
dan penilaian dokter. Ditambah panel admin sederhana untuk menyetujui booking dan mengelola dokter.

## Fitur

**Pemilik hewan**
- Beranda (landing), registrasi, login/logout
- Dashboard: statistik, kunjungan terdekat + nomor antrian, daftar hewan kesayangan
- Form booking 3 langkah: Data hewan → Dokter & jadwal → Konfirmasi
  - pilih hewan tersimpan atau tambah hewan baru (otomatis tersimpan)
  - jam kosong dihitung dari jadwal dokter; jam yang sudah diambil tidak muncul
- Halaman "Booking berhasil", detail booking (menunggu / disetujui + nomor antrian / ditolak / dibatalkan / selesai)
- Batalkan booking, riwayat booking dengan filter status
- Penilaian dokter (bintang 1–5 + ulasan) → halaman terima kasih
- Jadwal dokter (publik)
- **Kelola data hewan: tambah, ubah, hapus**
- **Ubah booking** (dokter / tanggal / jam / keluhan) selama masih *menunggu konfirmasi*
- **Hapus booking** dari riwayat (hanya yang *dibatalkan* atau *ditolak*)

**Admin klinik** (`/admin`)
- Dashboard: booking menunggu & jadwal hari ini
- Setujui booking (nomor antrian otomatis `A-001`, `A-002`, … per hari), tolak dengan alasan, tandai selesai + catatan dokter
- CRUD dokter beserta jadwal praktik per hari (tambah, ubah, hapus / nonaktifkan bila sudah punya riwayat)
- **CRUD booking**: tambah booking atas nama pemilik (mis. pendaftaran via WhatsApp), ubah (jadwal, status, catatan), dan hapus
  - jam bentrok otomatis ditolak; nomor antrian dibuat otomatis saat status *Disetujui*

## Cara menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL kosong bernama `khp_vet` (sesuaikan `DB_*` di `.env` bila perlu), lalu:

```bash
php artisan migrate --seed
npm install
npm run dev          # terminal 1
php artisan serve    # terminal 2  → http://localhost:8000
```

Untuk produksi / bila tidak ingin menjalankan `npm run dev`: `npm run build` (cukup sekali, lalu hanya `php artisan serve`).


## Panel Admin

Login admin: `/admin/masuk` (akun awal dari seeder: `admin@khpvet.test` / `password` — **segera ganti kata sandinya**).

| Menu | Alamat | Fungsi |
|---|---|---|
| Dashboard | `/admin` | Statistik hari ini, tren booking 7 hari, booking terbaru |
| Jadwal Dokter | `/admin/dokter` | Tambah/ubah dokter + jam praktik per hari |
| Verifikasi Booking | `/admin/verifikasi` | Setujui / tolak booking (nomor antrean otomatis) |
| Manajemen Antrean | `/admin/antrean` | Antrean per tanggal, selesaikan kunjungan + catatan dokter |
| Rekap Rating Dokter | `/admin/rating` | Rata-rata bintang dan ulasan per dokter |
| Laporan | `/admin/laporan` | Rekap per rentang tanggal, unduh CSV, cetak |

## Urutan setup agar booking & jadwal dokter berjalan

1. Nyalakan MySQL (Laragon → Start All), pastikan database `khp_vet` ada.
2. `php artisan migrate` lalu `php artisan db:seed` (mengisi admin + 3 dokter + jadwal; aman diulang).
3. `npm run build` (wajib setelah ada perubahan tampilan).
4. Login admin → menu **Jadwal Dokter**: pastikan ada dokter berstatus *aktif* dan minimal satu hari praktik dicentang.
5. Login sebagai pemilik → buat booking. Jam hanya muncul pada hari praktik dokter.

## Pemecahan masalah

**Error `Unable to locate file in Vite manifest: resources/css/app.css`**
Artinya aset CSS/JS belum di-build. Jalankan salah satu:
```bash
npm install
npm run build     # sekali saja, setelah itu cukup php artisan serve
# atau, saat mengembangkan:
npm run dev       # biarkan terminal ini tetap terbuka
```
Jika Anda mengubah tampilan (file di `resources/`), jalankan `npm run build` lagi.

**Error koneksi database (`SQLSTATE[HY000] [1049] Unknown database`)**
Buat database `khp_vet` terlebih dahulu (Laragon → Database → buat baru), pastikan MySQL menyala, lalu `php artisan migrate --seed`.

## Akun contoh (dari seeder)

| Peran | Email | Kata sandi |
|-------|-------|-----------|
| Admin | admin@khpvet.test | password |
| Pemilik | nadhila@khpvet.test | password |

Ganti kata sandi ini sebelum dipakai di server sungguhan.

## Alur uji cepat
1. Login sebagai pemilik → **Buat Booking Baru** → ikuti 3 langkah → kirim.
2. Login sebagai admin → buka booking tersebut → **Setujui**.
3. Kembali sebagai pemilik: detail booking menampilkan nomor antrian.
4. Admin → **Tandai selesai** (isi catatan dokter).
5. Pemilik → detail booking → **Beri Penilaian**.

Jalankan tes: `php artisan test`

## Struktur singkat
- `app/Models` — User, Pet, Doctor, DoctorSchedule, Booking, Rating
- `app/Http/Controllers` — Auth, Home, Dashboard, Pet, Booking, Rating; `Admin/` untuk panel admin
- `app/Http/Middleware/EnsureRole.php` — pembatas akses `owner` / `admin`
- `config/clinic.php` — nama, alamat, nomor WhatsApp klinik (ubah sesuai kebutuhan)
- `resources/views` — Blade; `booking/` untuk wizard, `admin/` untuk panel admin

## Dua database terpisah (admin & pelanggan)

| Database | Isi | Koneksi |
|---|---|---|
| `khp_vet_admin` | `admins` (akun admin), `doctors`, `doctor_schedules` | `admin` (`DB_ADMIN_*`) |
| `khp_vet_pelanggan` | `users` (pelanggan), `pets`, `bookings`, `ratings`, dst. | default (`DB_*`) |

Login admin memakai guard `admin` (`/admin/masuk`), login pelanggan memakai guard `web` (`/masuk`).
Tabel `bookings` dan `ratings` menyimpan `doctor_id` tanpa foreign key karena dokter berada di database lain.

Cara menyiapkan (MySQL harus sudah menyala):

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS khp_vet_admin; CREATE DATABASE IF NOT EXISTS khp_vet_pelanggan;"

php artisan migrate                                                            # database pelanggan
php artisan migrate --database=admin --path=database/migrations/admin          # database admin
php artisan db:seed                                                            # akun admin, dokter, contoh data
```

Akun admin awal: `admin@khpvet.test` / `password` (segera ganti).

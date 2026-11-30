<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

/**
 * Membuat (atau memulihkan) akun admin klinik di database ADMIN.
 *
 *   php artisan db:seed --class=AdminSeeder
 *
 * Aman dijalankan berulang kali. Bila akun sudah ada, kata sandinya disetel
 * ulang ke "password" - berguna saat admin tidak bisa login. Segera ganti
 * kata sandinya setelah berhasil masuk.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@khpvet.test'],
            [
                'name' => 'Admin KHP Vet',
                'phone' => '081200000000',
                'password' => 'password', // di-hash otomatis oleh cast "hashed"
            ]
        );
    }
}

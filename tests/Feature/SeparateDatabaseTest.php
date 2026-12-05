<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Memastikan data admin dan data pelanggan benar-benar berada di database berbeda.
 */
class SeparateDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabel_admin_hanya_ada_di_database_admin(): void
    {
        $this->assertTrue(Schema::connection('admin')->hasTable('admins'));
        $this->assertTrue(Schema::connection('admin')->hasTable('doctors'));
        $this->assertTrue(Schema::connection('admin')->hasTable('doctor_schedules'));

        $this->assertFalse(Schema::connection('sqlite')->hasTable('admins'));
        $this->assertFalse(Schema::connection('sqlite')->hasTable('doctors'));
        $this->assertFalse(Schema::connection('sqlite')->hasTable('doctor_schedules'));
    }

    public function test_tabel_pelanggan_tidak_ada_di_database_admin(): void
    {
        $this->assertTrue(Schema::connection('sqlite')->hasTable('users'));
        $this->assertTrue(Schema::connection('sqlite')->hasTable('bookings'));

        $this->assertFalse(Schema::connection('admin')->hasTable('users'));
        $this->assertFalse(Schema::connection('admin')->hasTable('bookings'));
    }

    public function test_data_tersimpan_di_database_masing_masing(): void
    {
        Admin::factory()->create(['email' => 'admin@khpvet.test']);
        User::factory()->create(['email' => 'pelanggan@khpvet.test']);
        Doctor::create(['name' => 'drh. Terpisah', 'specialization' => 'Dokter Umum']);

        $this->assertDatabaseHas('admins', ['email' => 'admin@khpvet.test'], 'admin');
        $this->assertDatabaseHas('doctors', ['name' => 'drh. Terpisah'], 'admin');
        $this->assertDatabaseHas('users', ['email' => 'pelanggan@khpvet.test']);

        $this->assertDatabaseMissing('users', ['email' => 'admin@khpvet.test']);
    }
}

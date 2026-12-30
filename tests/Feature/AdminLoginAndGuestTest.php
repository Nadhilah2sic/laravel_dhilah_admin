<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginAndGuestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Tampilan memakai Vite; test tidak perlu menunggu `npm run build`.
        $this->withoutVite();
    }

    private function makeAdmin(): Admin
    {
        // Kata sandi bawaan UserFactory adalah "password".
        return Admin::factory()->create(['email' => 'admin@khpvet.test']);
    }

    public function test_halaman_login_admin_dapat_dibuka(): void
    {
        $this->get(route('admin.login'))->assertRedirect('/masuk');
        $this->get(route('login'))->assertOk();
    }

    public function test_admin_dapat_login_dan_membuka_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $this->post(route('login.store'), [
            'email' => 'admin@khpvet.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_login_admin_gagal_bila_kata_sandi_salah(): void
    {
        $this->makeAdmin();

        $this->post(route('login.store'), [
            'email' => 'admin@khpvet.test',
            'password' => 'salah-total',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_pemilik_hewan_masuk_ke_dashboard_pelanggan(): void
    {
        User::factory()->create(['role' => 'owner', 'email' => 'pemilik@khpvet.test']);

        $this->post(route('login.store'), [
            'email' => 'pemilik@khpvet.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        // Akun pelanggan hanya masuk sebagai pelanggan, tidak pernah sebagai admin.
        $this->assertGuest('admin');
        $this->assertAuthenticated('web');
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_pelanggan_tidak_dilempar_ke_halaman_admin_yang_tadi_dibuka(): void
    {
        User::factory()->create(['role' => 'owner', 'email' => 'pemilik@khpvet.test']);

        $this->get(route('admin.dashboard'));

        $this->post(route('login.store'), [
            'email' => 'pemilik@khpvet.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_admin_yang_sudah_login_tidak_melihat_form_login_lagi(): void
    {
        $this->actingAs($this->makeAdmin(), 'admin')
            ->get(route('login'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_akun_users_ber_role_admin_tidak_terjebak_redirect_berulang(): void
    {
        User::factory()->create(['role' => 'admin', 'email' => 'lama@khpvet.test']);

        $this->post(route('login.store'), [
            'email' => 'lama@khpvet.test',
            'password' => 'password',
        ])->assertRedirect(route('user.index'));

        $this->get(route('user.index'))->assertOk();
        $this->get(route('login'))->assertRedirect(route('user.index'));
    }

    public function test_tamu_yang_membuka_halaman_admin_diarahkan_ke_login_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.doctors.index'))->assertRedirect(route('login'));
    }

    public function test_tambah_ubah_hapus_dokter_di_admin_tampil_di_halaman_guest(): void
    {
        $admin = $this->makeAdmin();

        // 1. TAMBAH di admin -> muncul di halaman Guest
        $this->actingAs($admin, 'admin')->post(route('admin.doctors.store'), [
            'name' => 'drh. Uji Tambah',
            'specialization' => 'Dokter Umum',
            'bio' => 'Bio dokter uji.',
            'is_active' => 1,
            'slot_minutes' => 30,
            'schedule' => [1 => ['active' => 1, 'start' => '09:00', 'end' => '12:00']],
        ])->assertRedirect(route('admin.doctors.index'));

        $doctor = Doctor::where('name', 'drh. Uji Tambah')->firstOrFail();

        $this->post(route('admin.logout'));
        $this->assertGuest('admin');

        $this->get(route('schedule'))
            ->assertOk()
            ->assertSee('drh. Uji Tambah')
            ->assertSee('Bio dokter uji.')
            ->assertSee('Senin');

        // 2. UBAH di admin -> halaman Guest ikut berubah
        $this->actingAs($admin, 'admin')->put(route('admin.doctors.update', $doctor), [
            'name' => 'drh. Uji Ubah',
            'specialization' => 'Dokter Umum',
            'bio' => 'Bio sudah diganti.',
            'is_active' => 1,
            'slot_minutes' => 30,
            'schedule' => [2 => ['active' => 1, 'start' => '10:00', 'end' => '13:00']],
        ])->assertRedirect(route('admin.doctors.index'));

        $this->post(route('admin.logout'));

        $this->get(route('schedule'))
            ->assertOk()
            ->assertSee('drh. Uji Ubah')
            ->assertSee('Bio sudah diganti.')
            ->assertSee('Selasa')
            ->assertDontSee('drh. Uji Tambah');

        // 3. HAPUS di admin -> hilang dari halaman Guest
        $this->actingAs($admin, 'admin')->delete(route('admin.doctors.destroy', $doctor))->assertRedirect();
        $this->assertDatabaseMissing('doctors', ['id' => $doctor->id], 'admin');

        $this->post(route('admin.logout'));

        $this->get(route('schedule'))
            ->assertOk()
            ->assertDontSee('drh. Uji Ubah');
    }

    public function test_dokter_nonaktif_tidak_tampil_di_halaman_guest(): void
    {
        Doctor::create(['name' => 'drh. Aktif', 'specialization' => 'Dokter Umum', 'is_active' => true]);
        Doctor::create(['name' => 'drh. Nonaktif', 'specialization' => 'Dokter Umum', 'is_active' => false]);

        $this->get(route('schedule'))
            ->assertOk()
            ->assertSee('drh. Aktif')
            ->assertDontSee('drh. Nonaktif');
    }
}

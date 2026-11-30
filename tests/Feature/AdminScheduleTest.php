<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): Admin
    {
        return Admin::factory()->create();
    }

    private function doctor(): Doctor
    {
        return Doctor::create(['name' => 'drh. Uji Jadwal', 'specialization' => 'Dokter Umum']);
    }

    public function test_tamu_tidak_bisa_membuka_halaman_jadwal(): void
    {
        $this->get(route('admin.schedules.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_melihat_daftar_jadwal(): void
    {
        $doctor = $this->doctor();
        $doctor->schedules()->create(['day_of_week' => 1, 'start_time' => '08:00', 'end_time' => '12:00', 'slot_minutes' => 30]);

        $this->actingAs($this->admin(), 'admin')
            ->get(route('admin.schedules.index'))
            ->assertOk()
            ->assertSee('Kelola Jadwal Dokter')
            ->assertSee('drh. Uji Jadwal')
            ->assertSee('8 pasien');
    }

    public function test_admin_menambah_jadwal(): void
    {
        $doctor = $this->doctor();

        $this->actingAs($this->admin(), 'admin')->post(route('admin.schedules.store'), [
            'doctor_id' => $doctor->id,
            'day_of_week' => 2,
            'start_time' => '10:00',
            'end_time' => '14:00',
            'slot_minutes' => 30,
        ])->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseHas('doctor_schedules', ['doctor_id' => $doctor->id, 'day_of_week' => 2], 'admin');
    }

    public function test_tambah_jadwal_ditolak_bila_hari_sudah_ada_atau_jam_salah(): void
    {
        $doctor = $this->doctor();
        $doctor->schedules()->create(['day_of_week' => 2, 'start_time' => '10:00', 'end_time' => '14:00', 'slot_minutes' => 30]);
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->post(route('admin.schedules.store'), [
            'doctor_id' => $doctor->id, 'day_of_week' => 2,
            'start_time' => '09:00', 'end_time' => '11:00', 'slot_minutes' => 30,
        ])->assertSessionHasErrors('day_of_week');

        $this->actingAs($admin, 'admin')->post(route('admin.schedules.store'), [
            'doctor_id' => $doctor->id, 'day_of_week' => 3,
            'start_time' => '12:00', 'end_time' => '09:00', 'slot_minutes' => 30,
        ])->assertSessionHasErrors('end_time');

        $this->assertDatabaseCount('doctor_schedules', 1, 'admin');
    }

    public function test_admin_menghapus_jadwal(): void
    {
        $doctor = $this->doctor();
        $schedule = $doctor->schedules()->create(['day_of_week' => 4, 'start_time' => '08:00', 'end_time' => '12:00', 'slot_minutes' => 30]);

        $this->actingAs($this->admin(), 'admin')
            ->delete(route('admin.schedules.destroy', $schedule))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('doctor_schedules', ['id' => $schedule->id], 'admin');
    }

    public function test_jadwal_tidak_bisa_dihapus_bila_masih_ada_booking_aktif(): void
    {
        $doctor = $this->doctor();
        $date = Carbon::today()->addDays(3);
        $schedule = $doctor->schedules()->create([
            'day_of_week' => $date->dayOfWeek, 'start_time' => '08:00', 'end_time' => '12:00', 'slot_minutes' => 30,
        ]);

        $owner = User::factory()->create(['role' => 'owner']);
        $pet = Pet::create(['user_id' => $owner->id, 'name' => 'Milo', 'species' => 'Kucing']);
        Booking::create([
            'code' => Booking::generateCode(), 'user_id' => $owner->id, 'pet_id' => $pet->id,
            'doctor_id' => $doctor->id, 'booking_date' => $date->toDateString(),
            'booking_time' => '09:00', 'complaint' => 'Batuk', 'status' => 'approved',
        ]);

        $this->actingAs($this->admin(), 'admin')
            ->delete(route('admin.schedules.destroy', $schedule))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('doctor_schedules', ['id' => $schedule->id], 'admin');
    }
}

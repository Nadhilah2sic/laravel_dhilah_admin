<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingCrudTest extends TestCase
{
    use RefreshDatabase;

    private function makeDoctor(): Doctor
    {
        $doctor = Doctor::create(['name' => 'drh. Uji', 'specialization' => 'Dokter Umum']);
        foreach (range(0, 6) as $day) {
            $doctor->schedules()->create(['day_of_week' => $day, 'start_time' => '09:00', 'end_time' => '12:00', 'slot_minutes' => 30]);
        }

        return $doctor;
    }

    private function makeBooking(User $owner, Doctor $doctor, string $status = 'pending', string $time = '10:00'): Booking
    {
        $pet = Pet::create(['user_id' => $owner->id, 'name' => 'Milo', 'species' => 'Kucing']);

        return Booking::create([
            'code' => Booking::generateCode(), 'user_id' => $owner->id, 'pet_id' => $pet->id,
            'doctor_id' => $doctor->id, 'booking_date' => now()->addDays(3)->toDateString(),
            'booking_time' => $time, 'complaint' => 'Muntah', 'status' => $status,
        ]);
    }

    /* ---------------- Admin ---------------- */

    public function test_admin_dapat_menambah_booking(): void
    {
        $doctor = $this->makeDoctor();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $date = now()->addDays(2)->toDateString();

        $this->actingAs($admin)->get(route('admin.bookings.create'))->assertOk();

        $this->post(route('admin.bookings.store'), [
            'user_id' => $owner->id, 'pet_id' => 'new', 'new_pet_name' => 'Bruno', 'new_pet_species' => 'Anjing',
            'doctor_id' => $doctor->id, 'booking_date' => $date, 'booking_time' => '09:30',
            'complaint' => 'Gatal-gatal', 'status' => 'approved',
        ])->assertRedirect();

        $b = Booking::firstOrFail();
        $this->assertSame('approved', $b->status);
        $this->assertNotNull($b->queue_number);
        $this->assertDatabaseHas('pets', ['name' => 'Bruno', 'user_id' => $owner->id]);
        $this->assertNotContains('09:30', $doctor->availableSlots($date));
    }

    public function test_admin_tidak_bisa_double_booking_jam_yang_sama(): void
    {
        $doctor = $this->makeDoctor();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $existing = $this->makeBooking($owner, $doctor, 'pending', '10:00');

        $this->actingAs($admin)->post(route('admin.bookings.store'), [
            'user_id' => $owner->id, 'pet_id' => $existing->pet_id, 'doctor_id' => $doctor->id,
            'booking_date' => $existing->booking_date->toDateString(), 'booking_time' => '10:00',
            'complaint' => 'Cek', 'status' => 'pending',
        ])->assertSessionHasErrors('booking_time');

        $this->assertSame(1, Booking::count());
    }

    public function test_admin_tidak_bisa_memakai_hewan_milik_orang_lain(): void
    {
        $doctor = $this->makeDoctor();
        $admin = User::factory()->create(['role' => 'admin']);
        $ownerA = User::factory()->create(['role' => 'owner']);
        $ownerB = User::factory()->create(['role' => 'owner']);
        $petB = Pet::create(['user_id' => $ownerB->id, 'name' => 'Luna', 'species' => 'Kucing']);

        $this->actingAs($admin)->post(route('admin.bookings.store'), [
            'user_id' => $ownerA->id, 'pet_id' => $petB->id, 'doctor_id' => $doctor->id,
            'booking_date' => now()->addDays(2)->toDateString(), 'booking_time' => '09:00',
            'complaint' => 'Cek', 'status' => 'pending',
        ])->assertSessionHasErrors('pet_id');
    }

    public function test_admin_dapat_mengubah_booking_termasuk_jam_sendiri(): void
    {
        $doctor = $this->makeDoctor();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor, 'pending', '10:00');

        $this->actingAs($admin)->get(route('admin.bookings.edit', $b))->assertOk();

        // Jam tetap sama (tidak bentrok dengan dirinya sendiri), keluhan & status berubah.
        $this->put(route('admin.bookings.update', $b), [
            'user_id' => $owner->id, 'pet_id' => $b->pet_id, 'doctor_id' => $doctor->id,
            'booking_date' => $b->booking_date->toDateString(), 'booking_time' => '10:00',
            'complaint' => 'Muntah dan lemas', 'status' => 'approved',
        ])->assertRedirect(route('admin.bookings.show', $b));

        $b->refresh();
        $this->assertSame('Muntah dan lemas', $b->complaint);
        $this->assertSame('approved', $b->status);
        $this->assertNotNull($b->queue_number);

        // Pindah ke jam lain
        $this->put(route('admin.bookings.update', $b), [
            'user_id' => $owner->id, 'pet_id' => $b->pet_id, 'doctor_id' => $doctor->id,
            'booking_date' => $b->booking_date->toDateString(), 'booking_time' => '11:00',
            'complaint' => 'Muntah dan lemas', 'status' => 'approved',
        ])->assertRedirect();
        $this->assertSame('11:00', substr($b->fresh()->booking_time, 0, 5));
    }

    public function test_status_selesai_wajib_catatan_dokter_dan_tolak_wajib_alasan(): void
    {
        $doctor = $this->makeDoctor();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor);
        $base = [
            'user_id' => $owner->id, 'pet_id' => $b->pet_id, 'doctor_id' => $doctor->id,
            'booking_date' => $b->booking_date->toDateString(), 'booking_time' => '10:00', 'complaint' => 'Cek',
        ];

        $this->actingAs($admin)->put(route('admin.bookings.update', $b), $base + ['status' => 'completed'])
            ->assertSessionHasErrors('doctor_notes');
        $this->put(route('admin.bookings.update', $b), $base + ['status' => 'rejected'])
            ->assertSessionHasErrors('admin_message');
        $this->put(route('admin.bookings.update', $b), $base + ['status' => 'completed', 'doctor_notes' => 'Sehat'])
            ->assertSessionHasNoErrors();
        $this->assertNotNull($b->fresh()->completed_at);
    }

    public function test_admin_dapat_menghapus_booking(): void
    {
        $doctor = $this->makeDoctor();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor, 'approved');

        $this->actingAs($admin)->delete(route('admin.bookings.destroy', $b))
            ->assertRedirect(route('admin.bookings.index'));
        $this->assertDatabaseMissing('bookings', ['id' => $b->id]);
    }

    public function test_pemilik_tidak_bisa_memakai_rute_hapus_admin(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor);

        $this->actingAs($owner)->delete(route('admin.bookings.destroy', $b))->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('bookings', ['id' => $b->id]);
    }

    /* ---------------- Pemilik ---------------- */

    public function test_pemilik_dapat_mengubah_booking_menunggu(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor, 'pending', '10:00');

        $this->actingAs($owner)->get(route('booking.edit', $b))->assertOk();

        $this->put(route('booking.update', $b), [
            'doctor_id' => $doctor->id, 'booking_date' => $b->booking_date->toDateString(),
            'booking_time' => '10:30', 'complaint' => 'Diare', 'notes' => 'Sejak kemarin',
        ])->assertRedirect(route('booking.show', $b));

        $b->refresh();
        $this->assertSame('10:30', substr($b->booking_time, 0, 5));
        $this->assertSame('Diare', $b->complaint);
        $this->assertSame('pending', $b->status);
    }

    public function test_pemilik_tidak_bisa_mengubah_booking_yang_sudah_disetujui(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor, 'approved');

        $this->actingAs($owner)->get(route('booking.edit', $b))->assertRedirect(route('booking.show', $b));
        $this->put(route('booking.update', $b), [
            'doctor_id' => $doctor->id, 'booking_date' => $b->booking_date->toDateString(),
            'booking_time' => '11:00', 'complaint' => 'X',
        ])->assertRedirect(route('booking.show', $b));
        $this->assertSame('10:00', substr($b->fresh()->booking_time, 0, 5));
    }

    public function test_pemilik_tidak_bisa_mengubah_booking_orang_lain(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $other = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor);

        $this->actingAs($other)->get(route('booking.edit', $b))->assertNotFound();
        $this->delete(route('booking.destroy', $b))->assertNotFound();
    }

    public function test_pemilik_hanya_bisa_menghapus_booking_batal_atau_ditolak(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $active = $this->makeBooking($owner, $doctor, 'pending', '09:00');
        $cancelled = $this->makeBooking($owner, $doctor, 'cancelled', '09:30');

        $this->actingAs($owner)->delete(route('booking.destroy', $active))->assertSessionHas('error');
        $this->assertDatabaseHas('bookings', ['id' => $active->id]);

        $this->delete(route('booking.destroy', $cancelled))->assertRedirect(route('booking.history'));
        $this->assertDatabaseMissing('bookings', ['id' => $cancelled->id]);
    }

    public function test_halaman_riwayat_dan_detail_menampilkan_tombol(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $this->makeBooking($owner, $doctor, 'pending', '09:00');
        $this->makeBooking($owner, $doctor, 'cancelled', '09:30');

        $this->actingAs($owner)->get(route('booking.history'))
            ->assertOk()->assertSee('Ubah')->assertSee('Hapus');
    }

    /* ---------------- Hewan & dokter (CRUD yang sudah ada) ---------------- */

    public function test_crud_hewan_pemilik(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('pets.store'), ['name' => 'Kiko', 'species' => 'Burung'])->assertRedirect(route('pets.index'));
        $pet = Pet::firstOrFail();

        $this->put(route('pets.update', $pet), ['name' => 'Kiko Jr', 'species' => 'Burung'])->assertRedirect(route('pets.index'));
        $this->assertSame('Kiko Jr', $pet->fresh()->name);

        $this->delete(route('pets.destroy', $pet))->assertRedirect(route('pets.index'));
        $this->assertDatabaseMissing('pets', ['id' => $pet->id]);
    }

    public function test_crud_dokter_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'name' => 'drh. Baru', 'specialization' => 'Umum', 'slot_minutes' => 30, 'is_active' => 1,
            'schedule' => [1 => ['active' => 1, 'start' => '09:00', 'end' => '12:00']],
        ])->assertRedirect(route('admin.doctors.index'));
        $d = Doctor::firstOrFail();
        $this->assertCount(1, $d->schedules);

        $this->put(route('admin.doctors.update', $d), [
            'name' => 'drh. Ubah', 'specialization' => 'Umum', 'slot_minutes' => 30, 'is_active' => 1,
        ])->assertRedirect(route('admin.doctors.index'));
        $this->assertSame('drh. Ubah', $d->fresh()->name);

        $this->delete(route('admin.doctors.destroy', $d))->assertRedirect();
        $this->assertDatabaseMissing('doctors', ['id' => $d->id]);
    }
}

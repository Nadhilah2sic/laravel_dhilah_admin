<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * API penerima booking dari aplikasi Pengguna (POST /api/bookings).
 */
class ApiBookingTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $pet = Pet::create(['user_id' => $owner->id, 'name' => 'Milo', 'species' => 'Kucing']);
        $doctor = Doctor::create(['name' => 'drh. Uji', 'specialization' => 'Dokter Umum']);

        return [
            'code' => 'BK-2026-0099',
            'user_id' => $owner->id,
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '10:00',
            'complaint' => 'Tidak mau makan',
        ];
    }

    public function test_api_test_endpoint_menjawab(): void
    {
        $this->getJson('/api/test')->assertOk()->assertJson(['success' => true]);
    }

    public function test_booking_dari_pengguna_tersimpan_dan_kode_ganda_tidak_diduplikasi(): void
    {
        $data = $this->payload();

        $this->postJson('/api/bookings', $data)->assertCreated()->assertJson(['success' => true]);
        $this->assertDatabaseHas('bookings', ['code' => 'BK-2026-0099', 'status' => 'pending']);

        $this->postJson('/api/bookings', $data)->assertOk();
        $this->assertSame(1, Booking::where('code', 'BK-2026-0099')->count());
    }

    public function test_data_tidak_valid_ditolak_dengan_422(): void
    {
        $this->postJson('/api/bookings', ['code' => 'X'])->assertStatus(422)->assertJson(['success' => false]);
    }

    public function test_token_diperiksa_bila_admin_api_token_diisi(): void
    {
        config(['services.admin_api.token' => 'rahasia']);
        $data = $this->payload();

        $this->postJson('/api/bookings', $data)->assertStatus(401);
        $this->postJson('/api/bookings', $data, ['Authorization' => 'Bearer rahasia'])->assertCreated();
    }
}

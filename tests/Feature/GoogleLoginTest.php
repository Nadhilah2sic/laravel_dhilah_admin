<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'rahasia']);
    }

    private function fakeGoogle(string $email, bool $verified = true): void
    {
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'token']),
            'openidconnect.googleapis.com/*' => Http::response([
                'sub' => 'g-1', 'email' => $email, 'email_verified' => $verified, 'name' => 'Ina Cantik',
            ]),
        ]);
    }

    private function callbackFromGoogle()
    {
        return $this->withSession(['google_state' => 'abc'])->get(route('google.callback', ['state' => 'abc', 'code' => 'x']));
    }

    public function test_tombol_mengarah_ke_google(): void
    {
        $response = $this->get(route('google.redirect'));

        $this->assertStringStartsWith('https://accounts.google.com/', $response->headers->get('Location'));
    }

    public function test_pelanggan_baru_dibuatkan_akun(): void
    {
        $this->fakeGoogle('ina@example.com');

        $this->callbackFromGoogle()->assertRedirect(route('dashboard'));

        $this->assertAuthenticated('web');
        $this->assertDatabaseHas('users', ['email' => 'ina@example.com', 'google_id' => 'g-1', 'role' => 'owner']);
    }

    public function test_akun_lama_dihubungkan_dan_kata_sandi_belum_terverifikasi_diganti(): void
    {
        $user = User::factory()->create(['role' => 'owner', 'email_verified_at' => null]);
        $this->fakeGoogle($user->email);

        $this->callbackFromGoogle()->assertRedirect(route('dashboard'));

        $this->assertSame(1, User::count());
        $this->assertFalse(Hash::check('password', $user->fresh()->password));
    }

    public function test_state_salah_atau_email_belum_terverifikasi_ditolak(): void
    {
        $this->get(route('google.callback', ['state' => 'palsu', 'code' => 'x']))->assertRedirect(route('login'));

        $this->fakeGoogle('ina@example.com', false);
        $this->callbackFromGoogle()->assertRedirect(route('login'));

        $this->assertGuest('web');
        $this->assertDatabaseCount('users', 0);
    }
}

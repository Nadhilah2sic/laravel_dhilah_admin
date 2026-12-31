<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_bisa_mengatur_ulang_kata_sandi(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->get(route('login'))->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use ($user) {
            $this->assertStringContainsString('/atur-sandi/', $n->toMail($user)->actionUrl);
            $this->get(route('password.reset', ['token' => $n->token, 'email' => $user->email]))->assertOk();

            $this->post(route('password.update'), [
                'token' => $n->token,
                'email' => $user->email,
                'password' => 'sandi-baru-123',
                'password_confirmation' => 'sandi-baru-123',
            ])->assertRedirect(route('login'));

            return true;
        });

        $this->assertTrue(Hash::check('sandi-baru-123', $user->fresh()->password));
    }

    public function test_token_palsu_ditolak(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.update'), [
            'token' => 'salah',
            'email' => $user->email,
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ])->assertSessionHasErrors('email');
    }
}

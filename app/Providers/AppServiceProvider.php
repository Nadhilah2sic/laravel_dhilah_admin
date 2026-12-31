<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Email atur ulang kata sandi dalam bahasa Indonesia.
        ResetPassword::toMailUsing(fn ($user, string $token) => (new MailMessage)
            ->subject('Atur ulang kata sandi KHP Vet')
            ->greeting('Halo, '.$user->name)
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.')
            ->action('Atur ulang kata sandi', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Tautan ini berlaku selama 60 menit.')
            ->line('Abaikan email ini jika Anda tidak memintanya.')
            ->salutation('Salam, KHP Vet'));
    }
}

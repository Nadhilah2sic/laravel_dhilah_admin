<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * "Masuk dengan Google" khusus pelanggan (OAuth 2.0, tanpa paket tambahan).
 */
class GoogleAuthController extends Controller
{
    public function redirect(Request $request)
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return $this->fail('Login dengan Google belum diaktifkan.');
        }

        // "state" memastikan balasan dari Google memang untuk permintaan browser ini.
        $state = Str::random(40);
        $request->session()->put('google_state', $state);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request)
    {
        $state = $request->session()->pull('google_state');

        if (! $state || $request->query('state') !== $state || ! $request->query('code')) {
            return $this->fail('Login Google dibatalkan atau sesi habis. Silakan coba lagi.');
        }

        try {
            $token = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => $this->redirectUri(),
                'grant_type' => 'authorization_code',
                'code' => $request->query('code'),
            ])->throw()->json('access_token');

            $google = Http::withToken($token)
                ->get('https://openidconnect.googleapis.com/v1/userinfo')
                ->throw()
                ->json();
        } catch (RequestException|ConnectionException $e) {
            report($e);

            return $this->fail('Tidak bisa terhubung ke Google. Silakan coba lagi.');
        }

        if (empty($google['sub']) || empty($google['email']) || empty($google['email_verified'])) {
            return $this->fail('Email akun Google Anda belum terverifikasi.');
        }

        $user = User::where('google_id', $google['sub'])->first()
            ?? User::where('email', $google['email'])->first();

        // Akun admin tidak boleh masuk lewat Google.
        if ($user?->isAdmin() || Admin::where('email', $google['email'])->exists()) {
            return $this->fail('Akun admin harus masuk dengan email dan kata sandi.');
        }

        $user ??= new User([
            'name' => $google['name'] ?? Str::before($google['email'], '@'),
            'email' => $google['email'],
            'role' => 'owner',
            'password' => Str::random(40),
        ]);

        // Email akun lama belum pernah dibuktikan pemiliknya, jadi kata sandi lamanya
        // diganti agar orang lain yang lebih dulu mendaftarkan email ini tidak bisa masuk.
        if ($user->exists && ! $user->google_id && ! $user->email_verified_at) {
            $user->password = Str::random(40);
            $user->setRememberToken(Str::random(60));
        }

        $user->google_id = $google['sub'];
        $user->email_verified_at ??= now();
        $user->save();

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    private function redirectUri(): string
    {
        return config('services.google.redirect') ?: route('google.callback');
    }

    private function fail(string $message)
    {
        return redirect()->route('login')->with('error', $message);
    }
}

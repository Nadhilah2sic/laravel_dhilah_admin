<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'regex:/^[0-9+\s-]{9,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms' => ['accepted'],
        ], [
            'phone.regex' => 'Nomor WhatsApp tidak valid.',
            'terms.accepted' => 'Anda harus menyetujui syarat & ketentuan.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'], // di-hash otomatis oleh cast "hashed"
            'role' => 'owner',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat. Selamat datang di KHP Vet!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        // Cek akun admin dulu (tabel admins), lalu akun pelanggan (tabel users).
        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return $this->redirectAfterLogin($request, route('admin.dashboard'), true);
        }

        if (Auth::guard('web')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Akun lama di tabel users yang ber-role admin tidak punya dashboard pemilik.
            $home = Auth::guard('web')->user()->isAdmin() ? route('user.index') : route('dashboard');

            return $this->redirectAfterLogin($request, $home, false);
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah.'])
            ->onlyInput('email');
    }

    /**
     * Kembali ke halaman yang tadi dituju hanya bila sesuai dengan jenis akunnya,
     * supaya pelanggan tidak dilempar ke /admin, dan sebaliknya.
     */
    private function redirectAfterLogin(Request $request, string $home, bool $isAdmin)
    {
        $intended = $request->session()->pull('url.intended');
        $path = trim((string) parse_url((string) $intended, PHP_URL_PATH), '/');
        $isAdminPath = $path === 'admin' || str_starts_with($path, 'admin/');

        return redirect()->to($intended && $isAdminPath === $isAdmin ? $intended : $home);
    }

    public function redirectToGoogle()
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return $this->googleFailed('Login dengan Google belum diaktifkan.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Exception $e) {
            report($e);

            return $this->googleFailed('Login Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        if (! $googleUser->getEmail() || empty($googleUser->user['email_verified'])) {
            return $this->googleFailed('Email akun Google Anda belum terverifikasi.');
        }

        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $googleUser->getEmail())->first();

        // Akun admin tidak boleh masuk lewat Google.
        if ($user?->isAdmin() || Admin::where('email', $googleUser->getEmail())->exists()) {
            return $this->googleFailed('Akun admin harus masuk dengan email dan kata sandi.');
        }

        $user ??= new User([
            'name' => $googleUser->getName() ?? Str::before($googleUser->getEmail(), '@'),
            'email' => $googleUser->getEmail(),
            'role' => 'owner',
            'password' => Str::random(40),
        ]);

        // Email akun lama belum pernah dibuktikan pemiliknya, jadi kata sandi lamanya
        // diganti agar orang lain yang lebih dulu mendaftarkan email ini tidak bisa masuk.
        if ($user->exists && ! $user->google_id && ! $user->email_verified_at) {
            $user->password = Str::random(40);
            $user->setRememberToken(Str::random(60));
        }

        $user->google_id = $googleUser->getId();
        $user->email_verified_at ??= now();
        $user->save();

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    private function googleFailed(string $message)
    {
        return redirect()->route('login')->with('error', $message);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

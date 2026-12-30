<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

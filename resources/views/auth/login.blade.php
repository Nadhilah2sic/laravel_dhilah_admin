<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — KHP Vet</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login-admin.css') }}">
</head>
<body>
<div class="login-wrap">

    {{-- Panel kiri --}}
    <section class="login-left">
        <div class="brand">
            <span class="brand-logo"><img src="{{ asset('assets/images/logo-khp-vet.png') }}" alt="Logo KHP Vet"></span>
            <span class="brand-name">KHP Vet</span>
        </div>

        <div>
            <p class="badge-internal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                Untuk pemilik hewan &amp; tim klinik
            </p>
            <h1 class="headline">Pelayanan yang baik dimulai dari pengelolaan yang rapi.</h1>
            <p class="sub">Pelanggan bisa booking dokter, tim klinik bisa mengelola jadwal dan antrean, semua dari satu halaman masuk.</p>
        </div>

        <div>
            <svg class="paw" viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="30" cy="8" r="5.5"/><circle cx="54" cy="19" r="5.5"/><circle cx="62" cy="40" r="5.5"/>
                <path d="M34 30c-9 0-22 8-22 22 0 10 7 17 15 17 5 0 8-3 14-3 6 0 8 4 13 4 6 0 10-4 10-9 0-9-8-14-14-20-5-5-9-11-16-11z"/>
            </svg>
            <p class="copy">© {{ date('Y') }} KHP Vet · Untuk perawatan yang lebih baik.</p>
        </div>
    </section>

    {{-- Form --}}
    <section class="login-right">
        <div class="mobile-brand">
            <span class="brand-logo"><img src="{{ asset('assets/images/logo-khp-vet.png') }}" alt="Logo KHP Vet"></span>
            <span>KHP Vet</span>
        </div>

        <div class="card">
            <h2>Masuk</h2>
            <p class="lead">Gunakan akun pelanggan atau akun admin Anda.</p>

            @foreach (['status', 'success', 'error'] as $key)
                @if (session($key))
                    <div class="alert {{ $key !== 'error' ? 'alert-success' : '' }}">{{ session($key) }}</div>
                @endif
            @endforeach

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap @error('email') error @enderror">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required autofocus>
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                    </div>
                    @error('email')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="input-wrap @error('password') error @enderror">
                        <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        <button type="button" id="togglePassword" class="input-icon" aria-label="Tampilkan kata sandi">
                            <svg id="iconHide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><path d="m2 2 20 20"/></svg>
                            <svg id="iconShow" class="hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="forgot"><a href="{{ route('password.request') }}">Lupa kata sandi?</a></div>

                <button type="submit" class="btn-login">
                    Masuk
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </form>

            <a href="{{ route('google.redirect') }}" class="btn-google">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="#4285F4" d="M22.6 12.3c0-.8-.1-1.5-.2-2.3H12v4.3h5.9a5 5 0 0 1-2.2 3.3v2.8h3.6c2.1-1.9 3.3-4.8 3.3-8.1z"/><path fill="#34A853" d="M12 23c3 0 5.5-1 7.3-2.6l-3.6-2.8c-1 .7-2.3 1.1-3.7 1.1-2.9 0-5.3-1.9-6.2-4.5H2.1v2.8A11 11 0 0 0 12 23z"/><path fill="#FBBC05" d="M5.8 14.2a6.6 6.6 0 0 1 0-4.3V7.1H2.1a11 11 0 0 0 0 9.9l3.7-2.8z"/><path fill="#EA4335" d="M12 5.4c1.6 0 3.1.6 4.2 1.6l3.1-3.1A11 11 0 0 0 2.1 7.1l3.7 2.8C6.7 7.3 9.1 5.4 12 5.4z"/></svg>
                Masuk dengan Google
            </a>

            <div class="info">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <div>
                    <strong>Belum punya akun?</strong>
                    <span><a href="{{ route('register') }}">Daftar sebagai pemilik hewan</a></span>
                </div>
            </div>
        </div>

        <p class="help">Mengalami kendala ? Hubungi Administrator ya !</p>
    </section>
</div>

<script>
    const pwd = document.getElementById('password');
    document.getElementById('togglePassword').addEventListener('click', () => {
        const show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        document.getElementById('iconHide').classList.toggle('hidden', show);
        document.getElementById('iconShow').classList.toggle('hidden', !show);
    });
</script>
</body>
</html>

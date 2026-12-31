<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa kata sandi — KHP Vet</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login-admin.css') }}">
</head>
<body>
<div class="login-wrap" style="display:block">
    <section class="login-right" style="min-height:100vh">
        <div class="card">
            <h2>Lupa kata sandi</h2>
            <p class="lead">Masukkan email akun pelanggan Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap @error('email') error @enderror">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    </div>
                    @error('email')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-login">Kirim tautan</button>
            </form>

            <p class="help"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
        </div>
    </section>
</div>
</body>
</html>

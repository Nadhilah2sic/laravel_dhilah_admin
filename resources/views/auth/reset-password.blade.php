<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat kata sandi baru — KHP Vet</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login-admin.css') }}">
</head>
<body>
<div class="login-wrap" style="display:block">
    <section class="login-right" style="min-height:100vh">
        <div class="card">
            <h2>Buat kata sandi baru</h2>
            <p class="lead">Gunakan minimal 8 karakter.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap @error('email') error @enderror">
                        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" required>
                    </div>
                    @error('email')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password">Kata sandi baru</label>
                    <div class="input-wrap @error('password') error @enderror">
                        <input id="password" type="password" name="password" autocomplete="new-password" required>
                    </div>
                    @error('password')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi baru</label>
                    <div class="input-wrap @error('password_confirmation') error @enderror">
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                    </div>
                    @error('password_confirmation')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-login">Simpan kata sandi</button>
            </form>

            <p class="help"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
        </div>
    </section>
</div>
</body>
</html>

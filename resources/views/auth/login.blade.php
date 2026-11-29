@extends('layouts.app')
@section('title', 'Login Admin')

@section('content')
<div class="login-page">
    <section class="login-brand-panel">
        <div>
            <div class="login-logo-row">
                <div class="brand-mark light"><svg viewBox="0 0 24 24"><path d="M7.2 10.4c1.7 0 3-1.7 3-3.7s-1.3-3.5-3-3.5-3 1.5-3 3.5 1.3 3.7 3 3.7Zm9.6 0c1.7 0 3-1.7 3-3.7s-1.3-3.5-3-3.5-3 1.5-3 3.5 1.3 3.7 3 3.7ZM3.8 16.1c1.4-2.3 3.3-3.5 5.7-3.5 1.7 0 3.2.6 4.5 1.8 1.3-1.2 2.8-1.8 4.5-1.8 2.4 0 4.3 1.2 5.7 3.5-1.2 2.9-3.5 4.5-6.6 4.5-1.5 0-2.7-.4-3.6-1.2-.9.8-2.1 1.2-3.6 1.2-3.1 0-5.4-1.6-6.6-4.5Z"/></svg></div>
                <div><div class="login-brand-name">KHP Vet</div><div class="login-brand-sub">Admin Clinic</div></div>
            </div>
            <span class="eyebrow">KHUSUS TIM INTERNAL KLINIK</span>
            <h1>Pelayanan yang baik dimulai dari pengelolaan yang rapi.</h1>
            <p>Kelola jadwal dokter, verifikasi booking, dan antrean dalam satu ruang kerja yang nyaman.</p>
        </div>
        <div class="login-paw">✣</div>
        <div class="login-copy">© {{ date('Y') }} KHP Vet · Untuk pelayanan yang lebih baik.</div>
    </section>

    <section class="login-form-panel">
        <div class="login-card">
            <div class="login-card-head">
                <div class="login-card-icon">↗</div>
                <h2>Masuk Admin</h2>
                <p>Gunakan akun klinik untuk melanjutkan.</p>
            </div>

            @include('partials.flash')

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="label" for="email">Email admin</label>
                    <div class="input-icon-wrap"><span>✉</span><input id="email" type="email" name="email" value="{{ old('email') }}" class="input" placeholder="admin@khpvet.id" required autofocus></div>
                </div>
                <div>
                    <div class="flex items-center justify-between"><label class="label mb-0" for="password">Kata sandi</label><a class="forgot" href="#">Lupa kata sandi?</a></div>
                    <div class="input-icon-wrap"><span>●</span><input id="password" type="password" name="password" class="input" placeholder="••••••••" required><button type="button" class="password-toggle" onclick="togglePassword()">◉</button></div>
                </div>
                <button class="btn btn-primary btn-block login-submit">Masuk ke Panel Klinik <span>→</span></button>
            </form>

            <div class="secure-note"><span>ⓘ</span><p><strong>Akses terbatas</strong><br>Aktivitas pengelolaan dicatat untuk menjaga keamanan data klinik.</p></div>
            <p class="login-help">Mengalami kendala? Hubungi Administrator ya!</p>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(){ const el=document.getElementById('password'); el.type=el.type==='password'?'text':'password'; }
</script>
@endpush

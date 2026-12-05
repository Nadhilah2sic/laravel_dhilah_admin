<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — KHP Vet</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-admin.css') }}">
</head>
@php
    $authUser = auth('admin')->user();
    $initials = collect(preg_split('/\s+/', trim($authUser->name)))
        ->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
@endphp
<body>
<div class="shell">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-logo"><img src="{{ asset('assets/images/logo-khp-vet.png') }}" alt="Logo KHP Vet"></span>
            <span class="brand-name">KHP Vet</span>
        </div>

        <nav class="menu">
            <p class="menu-label">Ringkasan</p>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>

            <p class="menu-label">Manajemen</p>
            <a href="{{ route('admin.schedules.index') }}" class="{{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                Jadwal Dokter
            </a>
            <a href="{{ route('admin.verification') }}" class="{{ request()->routeIs('admin.verification') || request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                <svg class="ic" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
                Verifikasi Booking
            </a>
            <a href="{{ route('admin.queue') }}">
                <svg class="ic" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                Manajemen Antrean
            </a>

            <p class="menu-label">Transaksi</p>
            <a href="{{ route('admin.ratings') }}">
                <svg class="ic" viewBox="0 0 24 24"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></svg>
                Rekap Rating Dokter
            </a>
            <a href="{{ route('admin.reports') }}">
                <svg class="ic" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg>
                Laporan
            </a>
        </nav>

        <div class="sidebar-bottom menu">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ================= MAIN ================= --}}
    <div class="main">
        <header class="topbar">
            <div class="crumb">Klinik / @yield('crumb')</div>
            <div class="top-right">
                <label class="search">
                    <svg class="ic" style="width:15px;height:15px" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari booking, pemilik...">
                </label>
                <span class="bell" aria-label="Notifikasi">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                </span>
                <div class="profile">
                    <div class="avatar">{{ $initials }}</div>
                    <div>
                        <div class="profile-name">{{ $authUser->name }}</div>
                        <div class="profile-role">Admin Klinik</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>

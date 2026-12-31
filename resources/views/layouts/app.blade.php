<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('clinic.name') }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#eff5fe] text-slate-800 antialiased">
    {{-- Cangkang admin hanya untuk admin; tamu & pemilik hewan memakai navbar biasa. --}}
    @if (auth('admin')->check())
        <div class="min-h-screen lg:flex">
            <aside class="admin-sidebar">
                <div class="brand-wrap">
                    <div class="brand-mark">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.2 10.4c1.7 0 3-1.7 3-3.7s-1.3-3.5-3-3.5-3 1.5-3 3.5 1.3 3.7 3 3.7Zm9.6 0c1.7 0 3-1.7 3-3.7s-1.3-3.5-3-3.5-3 1.5-3 3.5 1.3 3.7 3 3.7ZM3.8 16.1c1.4-2.3 3.3-3.5 5.7-3.5 1.7 0 3.2.6 4.5 1.8 1.3-1.2 2.8-1.8 4.5-1.8 2.4 0 4.3 1.2 5.7 3.5-1.2 2.9-3.5 4.5-6.6 4.5-1.5 0-2.7-.4-3.6-1.2-.9.8-2.1 1.2-3.6 1.2-3.1 0-5.4-1.6-6.6-4.5Z"/></svg>
                    </div>
                    <div>
                        <div class="brand-name">KHP Vet</div>
                        <div class="brand-sub">Admin Clinic</div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <p class="sidebar-label">Ringkasan</p>
                    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <span class="nav-icon">▦</span><span>Dashboard</span>
                    </a>

                    <p class="sidebar-label mt-6">Manajemen</p>
                    <a class="sidebar-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}" href="{{ route('admin.doctors.index') }}">
                        <span class="nav-icon">♙</span><span>Jadwal Dokter</span>
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('admin.bookings.*') && !request()->routeIs('admin.queue') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                        <span class="nav-icon">▣</span><span>Verifikasi Booking</span>
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('admin.queue') ? 'active' : '' }}" href="{{ route('admin.queue') }}">
                        <span class="nav-icon">☷</span><span>Manajemen Antrean</span>
                    </a>

                    <p class="sidebar-label mt-6">Transaksi</p>
                    <a class="sidebar-link {{ request()->routeIs('admin.reports', 'admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                        <span class="nav-icon">◫</span><span>Laporan</span>
                    </a>
                </nav>

                <div class="sidebar-bottom">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="sidebar-link w-full text-left" type="submit"><span class="nav-icon">↪</span><span>Keluar</span></button>
                    </form>
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="admin-topbar">
                    <div class="min-w-0">
                        <div class="breadcrumb">Klinik / @yield('breadcrumb', 'Dashboard')</div>
                        <h1 class="topbar-title">@yield('page_title', 'Dashboard Klinik')</h1>
                        <p class="topbar-subtitle">Kelola aktivitas klinik dengan lebih mudah.</p>
                    </div>
                    <div class="topbar-right">
                        <div class="search-fake">⌕ <span>Cari booking, pemilik...</span></div>
                        <span class="notif">♧</span>
                        <div class="admin-profile">
                            <div class="avatar">{{ auth('admin')->user()->initials }}</div>
                            <div class="hidden sm:block">
                                <div class="profile-name">{{ auth('admin')->user()->name }}</div>
                                <div class="profile-role">Admin Klinik</div>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-1 px-5 pb-10 pt-5 lg:px-8">
                    @include('partials.flash')
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @include('partials.navbar')
        @yield('content')
    @endif

    @stack('scripts')
</body>
</html>

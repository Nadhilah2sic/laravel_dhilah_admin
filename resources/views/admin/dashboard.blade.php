@extends('admin.klinik.layout')
@section('title', 'Dashboard Klinik')
@section('crumb', 'Dashboard')

@section('content')
<div class="dashboard-page">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-error">{{ session('error') }}</div> @endif

    @php
        $maxVal = max($trend->max('value'), 1);
        $top = max(4, (int) (ceil($maxVal / 4) * 4));
        $W = 640; $H = 190; $padL = 30; $padR = 10; $padT = 10; $padB = 24;
        $plotW = $W - $padL - $padR; $plotH = $H - $padT - $padB;
        $n = max($trend->count() - 1, 1);
        $pts = $trend->values()->map(fn ($p, $i) => [round($padL + $plotW * $i / $n, 1), round($padT + $plotH - ($p['value'] / $top) * $plotH, 1)]);
        $line = $pts->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
        $area = $padL.','.($padT + $plotH).' '.$line.' '.($padL + $plotW).','.($padT + $plotH);
    @endphp

    <div class="page-head">
        <div>
            <h1>Dashboard Klinik</h1>
            <p>{{ today()->locale('id')->translatedFormat('l, j F Y') }} · Ringkasan aktivitas klinik hari ini.</p>
        </div>
        <a href="{{ route('admin.reports') }}" class="btn-add">Lihat Laporan</a>
    </div>

    <section class="stats">
        <div class="card stat"><div><span class="label">Booking hari ini</span><div class="value">{{ $stats['bookingsToday'] }}</div><span class="note">{{ $stats['delta'] === null ? 'Belum ada pembanding minggu lalu' : (($stats['delta'] >= 0 ? '↑ ' : '↓ ').abs($stats['delta']).'% dari pekan lalu') }}</span></div><span class="stat-icon tone-mint"><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/></svg></span></div>
        <div class="card stat"><div><span class="label">Perlu verifikasi</span><div class="value">{{ $stats['pending'] }}</div><span class="note">{{ $stats['newPending'] }} permintaan baru hari ini</span></div><span class="stat-icon tone-orange"><svg class="ic" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 3v3h8V3M8 13h8M8 17h5"/></svg></span></div>
        <div class="card stat"><div><span class="label">Antrean aktif</span><div class="value">{{ $stats['activeQueue'] }}</div><span class="note">{{ $stats['nextQueue'] ? 'Berikutnya: '.$stats['nextQueue']->queue_number.' · '.substr($stats['nextQueue']->booking_time, 0, 5) : 'Tidak ada antrean' }}</span></div><span class="stat-icon tone-violet"><svg class="ic" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></span></div>
        <div class="card stat"><div><span class="label">Selesai hari ini</span><div class="value">{{ $stats['completedToday'] }}</div><span class="note">{{ $stats['completedPct'] }}% dari booking hari ini</span></div><span class="stat-icon tone-green"><svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span></div>
    </section>

    <section class="grid-2">
        <div class="card panel">
            <h2>Tren Booking</h2>
            <p class="sub">{{ $trendFrom->locale('id')->translatedFormat('j M') }} – {{ $trendTo->locale('id')->translatedFormat('j M Y') }}</p>
            <div class="chart-meta"><span>Jumlah booking</span><span class="legend"><i></i> Booking masuk</span></div>
            <div class="chart"><div class="chart-y"><span>{{ $top }}</span><span>{{ (int)($top*.75) }}</span><span>{{ (int)($top*.5) }}</span><span>{{ (int)($top*.25) }}</span><span>0</span></div><div class="chart-body"><div class="plot"><span class="gl" style="top:0"></span><span class="gl" style="top:25%"></span><span class="gl" style="top:50%"></span><span class="gl" style="top:75%"></span><span class="gl" style="top:100%"></span><svg viewBox="0 0 {{ $W }} {{ $H }}" preserveAspectRatio="none"><polygon points="{{ $area }}" fill="#14b8a6" fill-opacity=".12"/><polyline points="{{ $line }}" fill="none" stroke="#14b8a6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg></div><div class="chart-x">@foreach($trend as $i => $item)<span style="left:{{ $i * 100 / max($trend->count()-1,1) }}%">{{ $item['label'] }}</span>@endforeach</div></div></div>
        </div>

        <div class="card panel activity">
            <h2>Aktivitas hari ini</h2>
            <div class="row"><span>Menunggu verifikasi</span><span class="pill pill-wait">Menunggu</span></div>
            <div class="big">{{ $stats['pending'] }} booking</div>
            <p class="hint">Verifikasi data sebelum jadwal kunjungan dimulai.</p>
            <a href="{{ route('admin.verification') }}" class="btn-primary">Periksa Booking <svg class="ic" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        </div>
    </section>

    <section class="card table-card">
        <h2>Booking Terbaru</h2>
        <div class="table-wrap"><table><thead><tr><th>ID Booking / Hewan</th><th>Dokter</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse($recent as $b)
            <tr><td><div class="code">{{ $b->code }}</div><div class="meta">{{ $b->pet->name }} · {{ $b->owner->name }}</div></td><td>{{ $b->doctor->name }}</td><td><div>{{ $b->booking_date->locale('id')->translatedFormat('j M Y') }}</div><div class="meta">{{ $b->time_label }}</div></td><td><span class="pill {{ $b->status === 'pending' ? 'pill-wait' : ($b->status === 'approved' ? 'pill-blue' : 'pill-green') }}">{{ $b->status_label }}</span></td><td><a href="{{ route('admin.bookings.show', $b) }}" class="act">Periksa →</a></td></tr>
        @empty
            <tr><td colspan="5" class="empty">Belum ada booking.</td></tr>
        @endforelse
        </tbody></table></div>
        <a href="{{ route('admin.bookings.index') }}" class="all-link">Lihat semua booking →</a>
    </section>
</div>
@endsection

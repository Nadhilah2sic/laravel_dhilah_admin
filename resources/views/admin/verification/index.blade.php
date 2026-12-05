@extends('admin.klinik.layout')
@section('title', 'Verifikasi Booking')
@section('crumb', 'Verifikasi Booking')

@section('content')
<div class="verification-page">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="page-head verification-head">
        <div>
            <h1>Verifikasi Booking</h1>
            <p>Tinjau data kunjungan dan terbitkan nomor antrean untuk pemilik.</p>
        </div>
    </div>

    @php
        $pendingCount = $bookings->count();
        $revisionCount = $processed->where('status', 'rejected')->count();
        $approvedToday = \App\Models\Booking::where('status', 'approved')->whereDate('updated_at', today())->count();
    @endphp

    <section class="verification-stats">
        <div class="card v-stat">
            <div>
                <p>Menunggu verifikasi</p>
                <strong>{{ $pendingCount }}</strong>
                <span>{{ $pendingCount > 0 ? $pendingCount.' booking perlu diperiksa' : 'Tidak ada booking menunggu' }}</span>
            </div>
            <span class="v-icon v-icon-amber">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/><circle cx="12" cy="15" r="3"/><path d="M12 13.5v1.8l1 0.7"/></svg>
            </span>
        </div>
        <div class="card v-stat">
            <div>
                <p>Perlu revisi</p>
                <strong>{{ $revisionCount }}</strong>
                <span>{{ $revisionCount > 0 ? 'Booking ditolak / perlu tindak lanjut' : 'Belum ada booking perlu revisi' }}</span>
            </div>
            <span class="v-icon v-icon-red">
                <svg class="ic" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
            </span>
        </div>
        <div class="card v-stat">
            <div>
                <p>Disetujui hari ini</p>
                <strong>{{ $approvedToday }}</strong>
                <span>Nomor antrean sudah diterbitkan</span>
            </div>
            <span class="v-icon v-icon-teal">
                <svg class="ic" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 3v3h8V3M8 12l2 2 5-5"/></svg>
            </span>
        </div>
    </section>

    <section class="card verification-filter-card">
        <div class="verification-filters">
            <div class="field">
                <label for="booking-search">Cari booking</label>
                <div class="field-with-icon">
                    <svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="booking-search" type="text" name="q" value="{{ request('q') }}" placeholder="ID booking, pemilik, atau hewan" />
                </div>
            </div>
            <div class="field">
                <label for="booking-status">Status</label>
                <select id="booking-status" name="status">
                    <option value="">Semua status</option>
                    <option value="pending">Menunggu Verifikasi</option>
                    <option value="approved">Disetujui</option>
                    <option value="rejected">Perlu Revisi</option>
                </select>
            </div>
            <div class="field">
                <label for="visit-date">Tanggal kunjungan</label>
                <input id="visit-date" type="text" value="Semua tanggal" readonly />
            </div>
        </div>

        <div class="verification-tabs">
            <a class="active" href="{{ route('admin.verification') }}">Semua Booking</a>
            <a href="{{ route('admin.verification') }}">Menunggu Verifikasi ({{ $pendingCount }})</a>
            <a href="{{ route('admin.verification') }}">Perlu Revisi ({{ $revisionCount }})</a>
        </div>

        <div class="table-wrap verification-table-wrap">
            <table class="verification-table">
                <thead>
                    <tr>
                        <th>ID Booking / Hewan</th>
                        <th>Dokter</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td>
                                <div class="code">{{ $b->code }}</div>
                                <div class="meta">{{ $b->pet->name }} · {{ $b->owner->name }}</div>
                            </td>
                            <td>{{ $b->doctor->name }}</td>
                            <td>
                                <div>{{ $b->booking_date->locale('id')->translatedFormat('j M Y') }}</div>
                                <div class="meta">{{ $b->time_label }}</div>
                            </td>
                            <td><span class="pill pill-wait">Menunggu Verifikasi</span></td>
                            <td><a href="{{ route('admin.bookings.show', $b) }}" class="act">Periksa →</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Tidak ada booking yang sedang menunggu verifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-foot verification-foot">
            <span>Menampilkan {{ $bookings->count() }} booking yang menunggu verifikasi</span>
            <span>Semua waktu dalam WIB</span>
        </div>
    </section>

    @if ($bookings->isNotEmpty())
        <section class="verification-actions">
            <div class="verification-note">
                <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <div><strong>Periksa setiap booking sebelum menyetujui.</strong><span>Nomor antrean akan dibuat otomatis setelah booking disetujui.</span></div>
            </div>
        </section>
    @endif
</div>
@endsection

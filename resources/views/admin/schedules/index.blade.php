@extends('admin.klinik.layout')
@section('title', 'Jadwal Dokter')
@section('crumb', 'Jadwal Dokter')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kelola Jadwal Dokter</h1>
            <p>Atur waktu praktik dan kapasitas kunjungan setiap dokter.</p>
        </div>
        <a href="{{ route('admin.schedules.create') }}" class="btn-add">
            Tambah Jadwal
            <svg class="ic" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <section class="card table-card">
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="filters">
            <div class="field">
                <label for="dokter">Dokter</label>
                <select id="dokter" name="dokter" onchange="this.form.submit()">
                    <option value="">Semua dokter</option>
                    @foreach ($doctors as $d)
                        <option value="{{ $d->id }}" @selected($filters['dokter'] === $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach (['tersedia' => 'Tersedia', 'penuh' => 'Penuh', 'nonaktif' => 'Nonaktif'] as $value => $label)
                        <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Dokter</th>
                        <th>Hari / Tanggal</th>
                        <th>Jam Praktik</th>
                        <th>Kuota</th>
                        <th>Ketersediaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        @php $s = $row['schedule']; @endphp
                        <tr>
                            <td>
                                <div class="doc">
                                    <span class="doc-avatar tone-{{ ['mint', 'orange', 'violet', 'green'][$s->doctor_id % 4] }}">
                                        {{ collect(preg_split('/\s+/', preg_replace('/^drh?\.\s*/i', '', $s->doctor->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
                                    </span>
                                    <div>
                                        <div class="code">{{ $s->doctor->name }}</div>
                                        <div class="meta">{{ $s->doctor->specialization }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $s->day_name }}</div>
                                <div class="meta">{{ $row['date']->translatedFormat('j M Y') }}</div>
                            </td>
                            <td>{{ str_replace(':', '.', substr($s->start_time, 0, 5)) }}–{{ str_replace(':', '.', substr($s->end_time, 0, 5)) }}</td>
                            <td>{{ $row['quota'] }} pasien</td>
                            <td>
                                @if ($row['status'] === 'penuh')
                                    <span class="pill pill-red">Penuh</span>
                                @elseif ($row['status'] === 'nonaktif')
                                    <span class="pill pill-gray">Nonaktif</span>
                                @else
                                    <span class="pill pill-green">Tersedia</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.doctors.edit', $s->doctor_id) }}" class="icon-btn icon-edit" title="Ubah jadwal">
                                        <svg class="ic" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.schedules.destroy', $s) }}"
                                          onsubmit="return confirm('Hapus jadwal {{ e($s->doctor->name) }} hari {{ $s->day_name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-del" title="Hapus jadwal">
                                            <svg class="ic" viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="m19 6-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada jadwal praktik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-foot">
            <span>Menampilkan {{ $rows->count() }} jadwal praktik</span>
            <span>Semua waktu dalam WIB</span>
        </div>
    </section>

    <div class="info-note">
        <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
        <div>
            <strong>Perubahan jadwal memengaruhi slot booking</strong>
            <p>Pastikan tidak ada kunjungan terkonfirmasi sebelum mengubah atau menghapus jadwal dokter.</p>
        </div>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'Dasbor')

@section('content')
<div class="min-h-[calc(100vh-5rem)] bg-[#eff5fe] text-[#0f2f57]">
<div class="mx-auto max-w-7xl px-4 py-10">
    @include('partials.flash')

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Halo, {{ auth()->user()->first_name }}! 👋</h1>
            <p class="mt-1 text-slate-500">
                {{ $petNames ? "Senang bisa membantu menjaga kesehatan $petNames." : 'Senang melihat Anda kembali.' }}
            </p>
        </div>
        <a href="{{ route('booking.create', ['baru' => 1]) }}" class="btn btn-primary px-5 py-3 text-base">Buat Booking Baru <x-icon name="plus" /></a>
    </div>

    <div class="mt-8 grid gap-5 md:grid-cols-3">
        @foreach ([
            ['Hewan terdaftar', $stats['pets'], $petNames ?: 'Belum ada hewan', 'paw', 'bg-[#ccfbf1]'],
            ['Booking aktif', $stats['active'], $stats['pending'].' menunggu, '.$stats['approved'].' disetujui', 'calendar', 'bg-[#ffedd5]'],
            ['Kunjungan selesai', $stats['done'], 'Sejak bergabung '.$joined, 'check-circle', 'bg-[#ede9fe]'],
        ] as [$label, $value, $sub, $icon, $bg])
            <div class="card rounded-2xl p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-slate-500">{{ $label }}</p>
                        <p class="mt-2 text-3xl font-bold">{{ $value }}</p>
                    </div>
                    <span class="rounded-xl p-3 {{ $bg }}"><x-icon :name="$icon" class="h-6 w-6" /></span>
                </div>
                <p class="mt-5 text-sm text-slate-500">{{ $sub }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-7 grid items-start gap-7 lg:grid-cols-3">
        <div class="card rounded-2xl p-7 lg:col-span-2">
            <h2 class="text-2xl font-bold">Kunjungan terdekat</h2>

            @if ($upcoming)
                <div class="mt-5 flex items-center justify-between gap-3">
                    <p class="text-sm text-slate-400">{{ $upcoming->code }}</p>
                    <span class="badge {{ $upcoming->status_color }}">● {{ $upcoming->status_label }}</span>
                </div>
                <div class="mt-4 flex items-center gap-4">
                    <span class="rounded-xl bg-[#ccfbf1] p-3"><x-icon :name="$upcoming->pet->species === 'Anjing' ? 'dog' : ($upcoming->pet->species === 'Kucing' ? 'cat' : 'paw')" class="h-6 w-6" /></span>
                    <div>
                        <p class="font-semibold">{{ $upcoming->pet->name }}</p>
                        <p class="text-sm text-slate-500">{{ $upcoming->pet->description }}</p>
                    </div>
                </div>
                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-slate-500">Dokter</dt><dd class="font-medium">{{ $upcoming->doctor->name }}</dd></div>
                    <div><dt class="text-sm text-slate-500">Jadwal</dt><dd class="font-medium">{{ $upcoming->booking_date->locale('id')->translatedFormat('j F Y') }} · {{ $upcoming->time_label }}</dd></div>
                </dl>
                <div class="mt-5 flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-5 py-4">
                    <div>
                        <p class="text-sm text-slate-500">Nomor antrean Anda</p>
                        <p class="text-3xl font-bold">{{ $upcoming->queue_number ?? '—' }}</p>
                    </div>
                    <a href="{{ route('booking.show', $upcoming) }}" class="btn border border-[#0f2f57] bg-white px-5 py-3 hover:bg-blue-50">Lihat Detail</a>
                </div>
            @else
                <p class="mt-4 text-slate-500">Belum ada kunjungan yang dijadwalkan.</p>
            @endif
        </div>

        <div class="card rounded-2xl p-7">
            <h2 class="text-2xl font-bold">Hewan kesayangan</h2>
            <ul class="mt-5 space-y-4">
                @forelse ($pets as $pet)
                    <li>
                        <a href="{{ route('booking.create', ['baru' => 1, 'hewan' => $pet->id]) }}" class="flex items-center gap-4" title="Booking untuk {{ $pet->name }}">
                            <span class="rounded-xl p-3 {{ $pet->species === 'Anjing' ? 'bg-[#ffedd5]' : 'bg-[#ccfbf1]' }}"><x-icon :name="$pet->species === 'Anjing' ? 'dog' : ($pet->species === 'Kucing' ? 'cat' : 'paw')" class="h-6 w-6" /></span>
                            <span>
                                <span class="block font-semibold">{{ $pet->name }}</span>
                                <span class="block text-sm text-slate-500">{{ $pet->description }}</span>
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Belum ada hewan.</li>
                @endforelse
            </ul>
            <a href="{{ route('pets.index') }}" class="btn btn-block mt-6 border border-[#0f2f57] bg-white py-3 hover:bg-blue-50">Kelola Data Hewan</a>
        </div>
    </div>
</div>
</div>
@endsection

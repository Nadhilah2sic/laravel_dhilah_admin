@extends('layouts.app')
@section('title', 'Sahabat sehat untuk setiap anabul')

@section('content')
<div class="bg-blue-50 text-slate-800">
    <section class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-10 md:grid-cols-2">
        <div>
            <p class="flex items-center gap-2 text-sm font-semibold text-teal-600"><x-icon name="shield" /> KLINIK HEWAN - Pekanbaru</p>
            <h1 class="mt-5 text-4xl font-extrabold leading-tight text-blue-950 md:text-5xl">Sahabat sehat untuk setiap anabul.</h1>
            <p class="mt-6 text-lg leading-relaxed text-slate-500">Perawatan penuh kasih dimulai dari booking yang mudah. Pilih dokter, tentukan jadwal, dan pantau kunjungan hewan kesayangan Anda dalam satu tempat.</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn btn-primary px-5 py-3">Daftar Sekarang <x-icon name="arrow-right" /></a>
                <a href="{{ route('schedule') }}" class="btn border border-blue-950 bg-white px-5 py-3 text-blue-950 hover:bg-blue-100">Cek Jadwal Dokter</a>
            </div>
            <ul class="mt-6 flex flex-wrap gap-6 text-sm text-slate-500"><li>✓ Dokter berpengalaman</li><li>✓ Jadwal transparan</li></ul>
        </div>
        <div>
            <img src="{{ asset('assets/images/hero-anabul.png') }}" alt="Ilustrasi kucing dan anjing" class="w-full rounded-3xl">
            <div class="card mt-5 flex items-center gap-4">
                <span class="rounded-xl bg-teal-100 p-3 text-blue-950"><x-icon name="calendar" class="h-6 w-6" /></span>
                <div>
                    <p class="font-semibold">Lebih tenang, tanpa antre lama</p>
                    <p class="text-sm text-slate-500">Dapatkan nomor antrean setelah booking disetujui.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="mx-auto max-w-6xl px-4 py-6">
        <h2 class="text-2xl font-bold text-blue-950">Perawatan tepat, untuk setiap kebutuhan</h2>
        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['stethoscope', 'bg-teal-100', 'Pemeriksaan Umum', 'Konsultasi, vaksinasi, dan pemeriksaan rutin untuk menjaga kesehatan anabul.'],
                ['heart-pulse', 'bg-orange-100', 'Bedah & Tindakan', 'Penanganan profesional dengan pendampingan sebelum dan sesudah tindakan.'],
                ['sparkles', 'bg-violet-100', 'Kulit & Bulu', 'Perawatan alergi, kesehatan kulit, dan bulu oleh dokter dermatologi.'],
            ] as [$icon, $bg, $title, $text])
                <div class="card">
                    <span class="inline-flex rounded-xl p-3 text-blue-950 {{ $bg }}"><x-icon :name="$icon" class="h-6 w-6" /></span>
                    <h3 class="mt-5 font-bold">{{ $title }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section id="cara" class="mx-auto max-w-6xl px-4 py-4">
        <div class="card flex flex-col gap-5 p-7 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold">Booking mudah dalam 3 langkah</h2>
                <p class="mt-2 text-slate-500">Lengkapi data hewan → Pilih dokter & jadwal → Tunggu verifikasi klinik.</p>
            </div>
            <a href="{{ route('register') }}" class="btn btn-primary px-5 py-3">Mulai Daftar <x-icon name="arrow-right" /></a>
        </div>
    </section>

    @if ($doctors->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-8">
            <h2 class="text-2xl font-bold text-blue-950">Dokter kami</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($doctors as $doctor)
                    <div class="card">
                        <p class="font-bold">{{ $doctor->name }}</p>
                        <p class="text-sm text-teal-600">{{ $doctor->specialization }}</p>
                        <p class="mt-3 text-sm text-slate-500">{{ $doctor->bio }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <footer class="px-4 py-8 text-center text-sm text-slate-500">© {{ date('Y') }} {{ config('clinic.name') }}</footer>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Buat Booking — Data Hewan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-3xl font-bold text-[#0f2f57]">Buat Booking Baru</h1>
    <p class="mb-8 text-slate-500">Ceritakan kebutuhan anabul, kami bantu siapkan perawatannya.</p>

    @include('booking._stepper', ['step' => 1])

    <form method="POST" action="{{ route('booking.store-pet') }}" class="grid items-start gap-7 lg:grid-cols-3">
        @csrf
        <div class="card p-7 lg:col-span-2">
            <h2 class="text-2xl font-bold text-[#0f2f57]">Data hewan</h2>
            <p class="mb-6 mt-1 text-slate-500">Langkah 1 dari 3 · Pilih hewan atau lengkapi keluhannya.</p>

            <div class="space-y-5">
                <div>
                    <label class="label" for="pet_id">Pilih hewan</label>
                    <select id="pet_id" name="pet_id" class="input">
                        <option value="">+ Hewan baru</option>
                        @foreach ($pets as $pet)
                            <option value="{{ $pet->id }}"
                                data-name="{{ $pet->name }}" data-species="{{ $pet->species }}"
                                data-breed="{{ $pet->breed }}" data-gender="{{ $pet->gender }}" data-age="{{ $pet->age }}"
                                @selected((string) old('pet_id', $draft['pet_id'] ?? '') === (string) $pet->id)>
                                {{ $pet->name }} — {{ trim($pet->species.' '.$pet->breed) }}
                            </option>
                        @endforeach
                    </select>
                    @error('pet_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                @php
                    $v = fn ($k) => old($k, $draft[$k] ?? '');
                @endphp
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama hewan</label>
                        <input id="name" name="name" value="{{ $v('name') }}" class="input @error('name') input-error @enderror" required>
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="species">Jenis hewan</label>
                        <select id="species" name="species" class="input" required>
                            @foreach (\App\Models\Pet::SPECIES as $s)
                                <option value="{{ $s }}" @selected($v('species') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('species')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="breed">Ras</label>
                        <input id="breed" name="breed" value="{{ $v('breed') }}" class="input">
                    </div>
                    <input type="hidden" id="gender" name="gender" value="{{ $v('gender') }}">
                    <div>
                        <label class="label" for="age">Usia</label>
                        <input id="age" name="age" value="{{ $v('age') }}" class="input" placeholder="Contoh: 2 tahun">
                    </div>
                </div>

                <div>
                    <label class="label" for="complaint">Keluhan utama</label>
                    <textarea id="complaint" name="complaint" rows="4" class="input @error('complaint') input-error @enderror" placeholder="Ceritakan gejala yang dialami hewan Anda" required>{{ $v('complaint') }}</textarea>
                    <p class="mt-1 text-[11px] text-slate-400">Jelaskan gejala dan sejak kapan keluhan muncul.</p>
                    @error('complaint')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="notes">Catatan tambahan (opsional)</label>
                    <input id="notes" name="notes" value="{{ $v('notes') }}" class="input" placeholder="Riwayat alergi, obat yang sedang dikonsumsi, dll.">
                </div>
            </div>

            <div class="mt-7 flex justify-between">
                <a href="{{ route('dashboard') }}" class="btn btn-outline px-5 py-3">Batal</a>
                <button class="btn btn-primary px-5 py-3">Lanjutkan <x-icon name="arrow-right" /></button>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="card p-7">
                <h3 class="text-2xl font-bold text-[#0f2f57]">Hewan terpilih</h3>
                <div class="mt-5 flex items-center gap-4">
                    <span class="rounded-xl bg-[#ccfbf1] p-3 text-[#0f2f57]">
                        <span data-icon="Kucing"><x-icon name="cat" class="h-6 w-6" /></span>
                        <span data-icon="Anjing" hidden><x-icon name="dog" class="h-6 w-6" /></span>
                        <span data-icon="lain" hidden><x-icon name="paw" class="h-6 w-6" /></span>
                    </span>
                    <div>
                        <p id="sideName" class="font-semibold">—</p>
                        <p id="sideDesc" class="text-sm text-slate-500"></p>
                    </div>
                </div>
                <p class="mt-5 text-slate-500">Data hewan ini diambil dari profil Anda. Pastikan usia dan keluhan sudah sesuai.</p>
            </div>
            <div class="flex gap-3 px-4">
                <span class="text-xl text-[#3b82f6]" aria-hidden="true">ⓘ</span>
                <div>
                    <p class="font-semibold text-[#0f2f57]">Bantu dokter memahami kondisi <span id="infoName">hewan Anda</span></p>
                    <p class="text-slate-500">Tuliskan keluhan sedetail mungkin. Untuk keadaan darurat, segera hubungi klinik.</p>
                </div>
            </div>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const $ = (id) => document.getElementById(id);
    function refreshSide() {
        $('sideName').textContent = $('name').value || '—';
        $('infoName').textContent = $('name').value || 'hewan Anda';
        $('sideDesc').textContent = [($('species').value + ' ' + $('breed').value).trim(), $('gender').value, $('age').value].filter(Boolean).join(' · ');
        const kind = ['Kucing', 'Anjing'].includes($('species').value) ? $('species').value : 'lain';
        document.querySelectorAll('[data-icon]').forEach((el) => el.hidden = el.dataset.icon !== kind);
    }

    $('pet_id').addEventListener('change', (e) => {
        const o = e.target.selectedOptions[0];
        $('name').value = o.dataset.name || '';
        $('species').value = o.dataset.species || 'Kucing';
        $('breed').value = o.dataset.breed || '';
        $('gender').value = o.dataset.gender || '';
        $('age').value = o.dataset.age || '';
        refreshSide();
    });
    ['name', 'species', 'breed', 'gender', 'age'].forEach((id) => $(id).addEventListener('input', refreshSide));
    refreshSide();
</script>
@endpush

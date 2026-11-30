@extends('admin.klinik.layout')
@section('title', 'Tambah Jadwal')
@section('crumb', 'Jadwal Dokter / Tambah')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Jadwal Dokter</h1>
            <p>Tentukan hari dan jam praktik. Kuota pasien dihitung otomatis dari durasi per pasien.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="card form-card">
        <form method="POST" action="{{ route('admin.schedules.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field full">
                    <label for="doctor_id">Dokter</label>
                    <select id="doctor_id" name="doctor_id" required>
                        <option value="">Pilih dokter</option>
                        @foreach ($doctors as $d)
                            <option value="{{ $d->id }}" @selected((int) old('doctor_id') === $d->id)>{{ $d->name }} — {{ $d->specialization }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="day_of_week">Hari praktik</label>
                    <select id="day_of_week" name="day_of_week" required>
                        <option value="">Pilih hari</option>
                        @foreach (\App\Models\Doctor::DAYS as $value => $name)
                            <option value="{{ $value }}" @selected(old('day_of_week') !== null && (int) old('day_of_week') === $value)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="slot_minutes">Durasi per pasien</label>
                    <select id="slot_minutes" name="slot_minutes" required>
                        @foreach ([15, 20, 30, 45, 60] as $m)
                            <option value="{{ $m }}" @selected((int) old('slot_minutes', 30) === $m)>{{ $m }} menit</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="start_time">Jam mulai</label>
                    <input id="start_time" type="time" name="start_time" value="{{ old('start_time', '08:00') }}" required>
                </div>

                <div class="field">
                    <label for="end_time">Jam selesai</label>
                    <input id="end_time" type="time" name="end_time" value="{{ old('end_time', '12:00') }}" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.schedules.index') }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-add">Simpan Jadwal</button>
            </div>
        </form>
    </section>
@endsection

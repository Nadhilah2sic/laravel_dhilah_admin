<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Halaman "Kelola Jadwal Dokter" (menu Manajemen > Jadwal Dokter).
 */
class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = $request->integer('dokter') ?: null;
        $status = $request->input('status');

        $schedules = DoctorSchedule::with('doctor')
            ->when($doctorId, fn ($q) => $q->where('doctor_id', $doctorId))
            ->whereHas('doctor')
            ->get()
            ->map(fn (DoctorSchedule $s) => $this->describe($s))
            ->when($status, fn ($rows) => $rows->where('status', $status))
            ->sortBy(fn ($row) => $row['date']->format('Y-m-d').$row['schedule']->start_time)
            ->values();

        return view('admin.schedules.index', [
            'rows' => $schedules,
            'doctors' => Doctor::orderBy('name')->get(['id', 'name']),
            'filters' => ['dokter' => $doctorId, 'status' => $status],
        ]);
    }

    public function create()
    {
        return view('admin.schedules.create', [
            'doctors' => Doctor::active()->orderBy('name')->get(['id', 'name', 'specialization']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', Rule::exists(Doctor::class, 'id')],
            'day_of_week' => ['required', 'integer', Rule::in(array_keys(Doctor::DAYS))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'slot_minutes' => ['required', 'integer', Rule::in([15, 20, 30, 45, 60])],
        ], [
            'doctor_id.required' => 'Pilih dokter terlebih dahulu.',
            'day_of_week.required' => 'Pilih hari praktik.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        // Satu dokter hanya boleh punya satu jadwal per hari (unique di database).
        $exists = DoctorSchedule::where('doctor_id', $data['doctor_id'])
            ->where('day_of_week', $data['day_of_week'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'day_of_week' => 'Dokter ini sudah punya jadwal pada hari tersebut.',
            ]);
        }

        DoctorSchedule::create($data);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function destroy(DoctorSchedule $schedule)
    {
        // Jangan hapus jadwal bila masih ada kunjungan (menunggu / disetujui)
        // pada hari praktik tersebut di tanggal yang akan datang.
        $hasUpcoming = Booking::where('doctor_id', $schedule->doctor_id)
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->whereDate('booking_date', '>=', Carbon::today()->toDateString())
            ->get(['booking_date'])
            ->contains(fn (Booking $b) => $b->booking_date->dayOfWeek === (int) $schedule->day_of_week);

        if ($hasUpcoming) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena masih ada kunjungan yang menunggu atau sudah disetujui pada hari tersebut.');
        }

        $label = $schedule->doctor->name.' ('.$schedule->day_name.')';
        $schedule->delete();

        return back()->with('success', "Jadwal praktik {$label} berhasil dihapus.");
    }

    /**
     * Susun data satu baris tabel: tanggal praktik terdekat, kuota, dan status.
     */
    private function describe(DoctorSchedule $schedule): array
    {
        $date = Carbon::today()->locale('id');
        while ($date->dayOfWeek !== (int) $schedule->day_of_week) {
            $date->addDay();
        }

        $start = Carbon::parse($schedule->start_time);
        $end = Carbon::parse($schedule->end_time);
        $quota = max(0, intdiv($start->diffInMinutes($end), max(1, $schedule->slot_minutes)));

        $booked = Booking::where('doctor_id', $schedule->doctor_id)
            ->whereDate('booking_date', $date->toDateString())
            ->whereIn('status', Booking::SLOT_STATUSES)
            ->count();

        $status = match (true) {
            ! $schedule->doctor->is_active => 'nonaktif',
            $quota > 0 && $booked >= $quota => 'penuh',
            default => 'tersedia',
        };

        return [
            'schedule' => $schedule,
            'date' => $date,
            'quota' => $quota,
            'booked' => $booked,
            'status' => $status,
        ];
    }
}

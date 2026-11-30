<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

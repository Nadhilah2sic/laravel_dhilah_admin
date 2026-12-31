<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

/**
 * Dashboard pemilik hewan (halaman setelah login pemilik).
 * Dashboard admin ada di Admin\DashboardController.
 */
class OwnerDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $stats = [
            'pets' => $user->pets()->count(),
            'active' => $user->bookings()->whereIn('status', Booking::ACTIVE_STATUSES)->count(),
            'pending' => $user->bookings()->where('status', 'pending')->count(),
            'approved' => $user->bookings()->where('status', 'approved')->count(),
            'done' => $user->bookings()->where('status', 'completed')->count(),
        ];

        // Kunjungan terdekat: booking yang masih berjalan dan jadwalnya belum lewat.
        $upcoming = $user->bookings()
            ->with(['pet', 'doctor'])
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->first();

        $pets = $user->pets()->latest()->take(4)->get();

        // Contoh hasil: "Milo dan Bruno".
        $petNames = $user->pets()->orderBy('id')->pluck('name')->join(', ', ' dan ');
        $joined = $user->created_at->locale('id')->translatedFormat('F Y');

        return view('dashboard', compact('stats', 'upcoming', 'pets', 'petNames', 'joined'));
    }
}

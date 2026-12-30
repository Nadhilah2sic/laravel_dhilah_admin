<?php

namespace App\Http\Controllers;

use App\Models\Doctor;

class HomeController extends Controller
{
    public function index()
    {
        // Yang sudah login langsung ke dashboardnya masing-masing.
        if (auth('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user = auth('web')->user()) {
            return redirect()->route($user->isAdmin() ? 'user.index' : 'dashboard');
        }

        $doctors = Doctor::active()->take(3)->get();

        return view('home', compact('doctors'));
    }

    public function schedule()
    {
        $doctors = Doctor::withRatingStats(Doctor::active()->with('schedules')->get());

        return view('schedule', compact('doctors'));
    }
}

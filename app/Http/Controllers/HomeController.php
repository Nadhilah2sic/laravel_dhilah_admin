<?php

namespace App\Http\Controllers;

use App\Models\Doctor;

class HomeController extends Controller
{
    public function schedule()
    {
        $doctors = Doctor::withRatingStats(Doctor::active()->with('schedules')->get());

        return view('schedule', compact('doctors'));
    }
}

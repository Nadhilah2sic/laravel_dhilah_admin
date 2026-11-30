<?php

namespace App\Http\Controllers;

use App\Models\Doctor;

class HomeController extends Controller
{
    public function schedule()
    {
        $doctors = Doctor::active()->with('schedules')->withAvg('ratings', 'stars')->withCount('ratings')->get();

        return view('schedule', compact('doctors'));
    }
}

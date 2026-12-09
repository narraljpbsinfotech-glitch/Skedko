<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Schedule;


class TeacherController extends Controller
{
    public function TeacherDashboard()
    {
        $teacherId = auth()->user()->id;
        $schedules = Schedule::where('teacher_id', $teacherId)->get();
        return view('Teacher.teacher', compact('schedules'));
    }
}

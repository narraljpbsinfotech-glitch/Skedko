<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule; // Huwag kalimutang i-import ang Schedule model

class StudentController extends Controller
{
    public function StudentDashboard()
{
    $userCourse  = trim((string) auth()->user()->course);
    $userSection = str_replace('Section ', '', trim((string) auth()->user()->section));

    $schedules = Schedule::whereRaw('TRIM(course) = ?', [$userCourse])
        ->whereRaw("REPLACE(TRIM(section), 'Section ', '') = ?", [$userSection])
        ->with('teacher')
        ->get();

    return view('Student.student', compact('schedules'));
}
}
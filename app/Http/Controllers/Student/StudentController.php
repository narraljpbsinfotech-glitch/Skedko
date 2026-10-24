<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;


class StudentController extends Controller
{
    public function StudentDashboard()
    {
        return view('Student.student');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\User;


class ShowstudentController extends Controller
{
    public function index(){
        $students = User::where('role', 'student')->get();
        return view('admin.showstudent', compact('students'));
    }

    public function getData(){
        $students = User::where('role', 'student')->get();
        return response()->json($students);
    }
}

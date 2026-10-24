<?php

namespace App\Http\Controllers;

use App\Models\User;



class ShowteacherController extends Controller
{
    public function index(){
        $teachers = User::where('role','teacher')->get();
        return view('admin.showteacher', compact('teachers'));
    }

    public function getData(){
        $teachers = User::where('role','teacher')->get();
        return response()->json($teachers);
    }
}

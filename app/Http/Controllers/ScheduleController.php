<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(){
        $schedules = Schedule::all();
        return view('admin.schedule', compact('schedules'));
    }

    public function create(){
        return view('admin.create');
    }

    public function store(Request $request){
        $request->validate([
            'subject_name'  => 'required|string|max:255',
            'section'       => 'required|string|max:255',
            'day'           => 'required|string',
            'start_time'    => 'required',
            'end_time'      => 'required',
            'room'          => 'required|string|max:255',
            'teacher_id'    => 'required|exists:users,id',
            'student_count' => 'required|integer',
        ]);

        Schedule::create($request->all());

        return redirect()->route('admin.schedule.index')->with('success', 'Schedule successfully added!');
    }
}
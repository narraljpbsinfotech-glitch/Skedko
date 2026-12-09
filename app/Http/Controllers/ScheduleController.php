<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(){
        $schedules = Schedule::all();
        return view('admin.schedule', compact('schedules'));
    }

    public function create(){
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.create', compact('teachers'));
    }

    public function store(Request $request){
        $request->validate([
        'subject_name'  => 'required|string|max:255',
        'section'       => 'required|string|max:255',
        'day'           => 'required|string',
        'start_time'    => 'required',
        'end_time'      => 'required',
        'room'          => 'required|string|max:255',
        'year_level'    => 'nullable|string|max:255',
        'course'        => 'required|string|max:255',
        'teacher_id'    => 'required|exists:users,id',
        'student_count' => 'required|integer',
    ]);

        Schedule::create($request->all());

        return redirect()->route('admin.schedule.index')->with('success', 'Schedule successfully added!');
    }

    public function edit ($id){
        $schedule = Schedule::findorfail($id);
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.edit', compact('schedule', 'teachers'));
    }

    public function update(Request $request, $id){
        $request->validate([
        'subject_name'  => 'required|string|max:255',
        'section'       => 'required|string|max:255',
        'day'           => 'required|string',
        'start_time'    => 'required',
        'end_time'      => 'required',
        'room'          => 'required|string|max:255',
        'year_level'    => 'nullable|string|max:255',
        'course'        => 'required|string|max:255',
        'teacher_id'    => 'required|exists:users,id',
        'student_count' => 'required|integer',
    ]);

        $schedule = Schedule::findorfail($id);
        $schedule->update($request->all());


        return redirect()->route('admin.schedule.index')->with('success', 'Schedule updated successfully!');
    }


    public function destroy($id){
        $schedule = Schedule::findorfail($id);
        $schedule->delete();

        return redirect()->route('admin.schedule.index')->with('success', 'Schedule deleted successfully!');
    }
}
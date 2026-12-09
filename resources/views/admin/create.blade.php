@extends('admin.admin_master')

@section('admin')
    @php
        $inputClass = 'mt-1.5 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
        $labelClass = 'block text-sm font-medium text-slate-700';
    @endphp

    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Add New Class Schedule</h2>
            <p class="text-sm text-slate-500 mt-0.5">Assign a subject, section, schedule, and teacher.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 sm:p-8">
            <form action="{{ route('admin.schedule.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="subject_name" class="{{ $labelClass }}">Subject Name</label>
                        <select name="subject_name" id="subject_name" class="{{ $inputClass }}">
                            <option value="">Select Subject</option>
                            <option value="FPROG">FPROG</option>
                            <option value="GEARTAPP">GEARTAPP</option>
                            <option value="GEKOMFIL">GEKOMFIL</option>
                            <option value="GEPEMOVE">GEPEMOVE</option>
                            <option value="GEPURPCO">GEPURPCO</option>
                            <option value="GEUNDETS">GEUNDETS</option>
                            <option value="INTCOM">INTCOM</option>
                            <option value="NSTPROG">NSTPROG</option>
                        </select>
                    </div>

                    <div>
                        <label for="section" class="{{ $labelClass }}">Section</label>
                        <select name="section" id="section" required class="{{ $inputClass }}">
                            <option value="">Select Section</option>
                            <option value="1A">Section 1A</option>
                            <option value="1B">Section 1B</option>
                            <option value="1C">Section 1C</option>
                        </select>
                    </div>

                    <div>
                        <label for="day" class="{{ $labelClass }}">Day</label>
                        <select name="day" id="day" required class="{{ $inputClass }}">
                            <option value="">Select Day</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                        </select>
                    </div>

                    <div>
                        <label for="course" class="{{ $labelClass }}">Course</label>
                        <select name="course" id="course" required class="{{ $inputClass }}">
                            <option value="">Select Course</option>
                            <option value="College of Architecture and Fine Arts">College of Architecture and Fine Arts</option>
                            <option value="College of Arts and Sciences">College of Arts and Sciences</option>
                            <option value="College of Business Administration">College of Business Administration</option>
                            <option value="College of Computing Studies">College of Computing Studies</option>
                            <option value="College of Criminal Justice Education">College of Criminal Justice Education</option>
                            <option value="College of Education">College of Education</option>
                            <option value="College of Engineering">College of Engineering</option>
                            <option value="College of Hospitality Management">College of Hospitality Management</option>
                            <option value="College of Industrial Technology">College of Industrial Technology</option>
                        </select>
                    </div>

                    <div>
                        <label for="year_level" class="{{ $labelClass }}">Year Level</label>
                        <select name="year_level" id="year_level" required class="{{ $inputClass }}">
                            <option value="">Select Year Level</option>
                            <option value="First Year">First Year</option>
                            <option value="Second Year">Second Year</option>
                            <option value="Third Year">Third Year</option>
                            <option value="Fourth Year">Fourth Year</option>
                        </select>
                    </div>

                    <div>
                        <label for="room" class="{{ $labelClass }}">Room</label>
                        <input type="text" id="room" name="room" required class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="start_time" class="{{ $labelClass }}">Start Time</label>
                        <input type="time" id="start_time" name="start_time" required class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="end_time" class="{{ $labelClass }}">End Time</label>
                        <input type="time" id="end_time" name="end_time" required class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="teacher_id" class="{{ $labelClass }}">Teacher</label>
                        <select name="teacher_id" id="teacher_id" required class="{{ $inputClass }}">
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="student_count" class="{{ $labelClass }}">Student Count</label>
                        <input type="text" id="student_count" name="student_count" required class="{{ $inputClass }}">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.schedule.index') }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors cursor-pointer">
                        Save Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
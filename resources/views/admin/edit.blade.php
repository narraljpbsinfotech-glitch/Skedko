@extends('admin.admin_master')

@section('admin')
    @php
        $inputClass = 'mt-1.5 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
        $labelClass = 'block text-sm font-medium text-slate-700';
    @endphp

    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Update Class Schedule</h2>
            <p class="text-sm text-slate-500 mt-0.5">Modify schedule details and assigned teacher.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 sm:p-8">
            <form action="{{ route('admin.schedule.update', $schedule->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="subject_name" class="{{ $labelClass }}">Subject Name</label>
                        <select name="subject_name" id="subject_name" class="{{ $inputClass }}">
                            <option value="">Select Subject</option>
                            @foreach (['FPROG', 'GEARTAPP', 'GEKOMFIL', 'GEPEMOVE', 'GEPURPCO', 'GEUNDETS', 'INTCOM', 'NSTPROG'] as $subj)
                                <option value="{{ $subj }}" @selected(old('subject_name', $schedule->subject_name) === $subj)>{{ $subj }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="section" class="{{ $labelClass }}">Section</label>
                        <select name="section" id="section" required class="{{ $inputClass }}">
                            <option value="">Select Section</option>
                            @foreach (['1A' => 'Section 1A', '1B' => 'Section 1B', '1C' => 'Section 1C'] as $secVal => $secLabel)
                                <option value="{{ $secVal }}" @selected(old('section', $schedule->section) === $secVal)>{{ $secLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="day" class="{{ $labelClass }}">Day</label>
                        <select name="day" id="day" required class="{{ $inputClass }}">
                            <option value="">Select Day</option>
                            @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayOption)
                                <option value="{{ $dayOption }}" @selected(old('day', $schedule->day) === $dayOption)>{{ $dayOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="course" class="{{ $labelClass }}">Course</label>
                        <select name="course" id="course" required class="{{ $inputClass }}">
                            <option value="">Select Course</option>
                            @foreach ([
                                'College of Architecture and Fine Arts',
                                'College of Arts and Sciences',
                                'College of Business Administration',
                                'College of Computing Studies',
                                'College of Criminal Justice Education',
                                'College of Education',
                                'College of Engineering',
                                'College of Hospitality Management',
                                'College of Industrial Technology',
                            ] as $courseOption)
                                <option value="{{ $courseOption }}" @selected(old('course', $schedule->course) === $courseOption)>{{ $courseOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="year_level" class="{{ $labelClass }}">Year Level</label>
                        <select name="year_level" id="year_level" required class="{{ $inputClass }}">
                            <option value="">Select Year Level</option>
                            @foreach (['First Year', 'Second Year', 'Third Year', 'Fourth Year'] as $yearOption)
                                <option value="{{ $yearOption }}" @selected(old('year_level', $schedule->year_level) === $yearOption)>{{ $yearOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="room" class="{{ $labelClass }}">Room</label>
                        <input type="text" id="room" name="room" value="{{ old('room', $schedule->room) }}" required class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="start_time" class="{{ $labelClass }}">Start Time</label>
                        <input type="time" id="start_time" name="start_time" value="{{ old('start_time', $schedule->start_time) }}" required class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="end_time" class="{{ $labelClass }}">End Time</label>
                        <input type="time" id="end_time" name="end_time" value="{{ old('end_time', $schedule->end_time) }}" required class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="teacher_id" class="{{ $labelClass }}">Teacher</label>
                        <select name="teacher_id" id="teacher_id" required class="{{ $inputClass }}">
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected((string) old('teacher_id', $schedule->teacher_id) === (string) $teacher->id)>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="student_count" class="{{ $labelClass }}">Student Count</label>
                        <input type="text" id="student_count" name="student_count" value="{{ old('student_count', $schedule->student_count) }}" required class="{{ $inputClass }}">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.schedule.index') }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors cursor-pointer">
                        Update Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
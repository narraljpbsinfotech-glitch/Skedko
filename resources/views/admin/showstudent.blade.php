@extends('admin.admin_master')

@section('student')
    <h2>List of Registered Students</h2>

    <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Section</th>
                <th>Course</th>
                <th>Year Level</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->section }}</td>
                    <td>{{ $student->course }}</td>
                    <td>{{ $student->year_level }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">No Registered Students Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
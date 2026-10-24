@extends('admin.admin_master')
@section('teacher')
    <h2>List of Registered Teacher</h2>

    <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>subject</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->subject}}</td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">No Registered Teacher Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
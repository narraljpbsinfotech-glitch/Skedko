@extends('admin.admin_master')
@section('admin')
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        {{ __('Log Out') }}
    </button>
</form>


    <div class="container py-4">
      <h2>Master Class Schedule</h2>
      <a href="{{route('admin.schedule.create')}}" >Add New Schedule</a>
        @if(session('Success'))
        <div>
            {{session('success')}}
        </div>
        @endif

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th> Subject Time </th>
                    <th> Section </th>
                    <th> Day </th>
                    <th> Time </th>
                    <th> Room </th>
                    <th> Actions </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $sched )
                    <tr>
                        <td>{{$sched->subject_name}}</td>
                        <td>{{$sched->section}}</td>
                        <td>{{$sched->day}}</td>
                        <td>{{$sched->start_time}}</td>
                        <td>{{$sched->end_time}}</td>
                        <td>{{$sched->room}}</td>
                        <td>
                            <a href="#">Edit</a>
                            <a href="#">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
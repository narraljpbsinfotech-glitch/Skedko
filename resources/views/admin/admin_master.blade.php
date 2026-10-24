<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Admin Dashboard </title>
</head>
<body>
  <h1>Admin Dashboard</h1>
  
  @yield('admin')
  <a href="{{ route('admin.schedule.index') }}">Master Schedule</a>
  @yield('student')
  <a href="{{route('admin.student')}}">Student</a>
  @yield('teacher')
  <a href="{{route('admin.teacher')}}">Teacher</a>
</body>
</html>
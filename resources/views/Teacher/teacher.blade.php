<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>TeacherDashboard</title>
</head>
<body>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        {{ __('Log Out') }}
    </button>
</form>
  <h1>Teacher Dashboard</h1>
</body>
</html>
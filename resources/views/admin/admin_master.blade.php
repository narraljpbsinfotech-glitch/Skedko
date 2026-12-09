<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.schedule.index') }}" class="text-lg font-bold text-slate-900 tracking-tight">
                    Admin Dashboard
                </a>
                <nav class="flex items-center gap-4 text-sm font-medium">
                    <a href="{{ route('admin.schedule.index') }}" class="text-slate-600 hover:text-indigo-600 transition-colors">
                        Master Schedule
                    </a>
                    <a href="{{ route('admin.schedule.create') }}" class="text-slate-600 hover:text-indigo-600 transition-colors">
                        Add Schedule
                    </a>
                    <a href="{{ route('admin.student') }}" class="text-slate-600 hover:text-indigo-600 transition-colors">
                        Student
                    </a>
                    <a href="{{ route('admin.teacher') }}" class="text-slate-600 hover:text-indigo-600 transition-colors">
                        Teacher
                    </a>
                </nav>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3.5 py-1.5 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-md transition-colors cursor-pointer">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @yield('admin')
        @yield('student')
        @yield('teacher')
    </main>

</body>
</html>
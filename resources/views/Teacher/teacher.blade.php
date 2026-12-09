<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Teacher Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="text-lg font-bold text-slate-900 tracking-tight">Teacher Dashboard</span>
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
        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6">
            <h1 class="text-2xl font-bold text-slate-900">Welcome, {{ auth()->user()->name }}</h1>
            <p class="mt-2 text-sm text-slate-600">
                <span class="font-semibold text-slate-800">Subject:</span>
                @if (is_array(auth()->user()->subject))
                    {{ implode(', ', auth()->user()->subject) }}
                @else
                    {{ auth()->user()->subject }}
                @endif
            </p>
        </div>

        <div>
            <div class="mb-4">
                <h2 class="text-xl font-bold text-slate-900">Assigned Schedule</h2>
                <p class="text-sm text-slate-500 mt-0.5">Your subjects, sections/rooms, and class schedules.</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <th class="py-3.5 px-4">Subject</th>
                            <th class="py-3.5 px-4">Section / Room</th>
                            <th class="py-3.5 px-4">Date &amp; Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($schedules as $teacherSched)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">{{ $teacherSched->subject_name }}</td>
                                <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                                    {{ $teacherSched->section }}
                                    @if ($teacherSched->room)
                                        <span class="text-slate-400 mx-1">/</span>
                                        <span>{{ $teacherSched->room }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                                    {{ $teacherSched->day }} -
                                    {{ \Carbon\Carbon::parse($teacherSched->start_time)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($teacherSched->end_time)->format('h:i A') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 px-4 text-center text-slate-500">
                                    No schedule available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
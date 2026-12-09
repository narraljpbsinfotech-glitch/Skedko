<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="text-lg font-bold text-slate-900 tracking-tight">Student Dashboard</span>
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
            <div class="mt-3 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-6 text-sm text-slate-600">
                <p><span class="font-semibold text-slate-800">Course:</span> {{ auth()->user()->course }}</p>
                <p><span class="font-semibold text-slate-800">Section:</span> {{ auth()->user()->section }}</p>
            </div>
        </div>

        <div>
            <div class="mb-4">
                <h2 class="text-xl font-bold text-slate-900">Class Schedule</h2>
                <p class="text-sm text-slate-500 mt-0.5">Your assigned subjects, days, rooms, and instructors.</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <th class="py-3.5 px-4">Subject Name</th>
                            <th class="py-3.5 px-4">Section</th>
                            <th class="py-3.5 px-4">Day</th>
                            <th class="py-3.5 px-4">Oras (Time)</th>
                            <th class="py-3.5 px-4">Room</th>
                            <th class="py-3.5 px-4">Teacher</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($schedules as $sched)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">{{ $sched->subject_name }}</td>
                                <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->section }}</td>
                                <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->day }}</td>
                                <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                                    <!-- Pag-format ng oras gamit ang Carbon patungong 12-hour AM/PM -->
                                    {{ \Carbon\Carbon::parse($sched->start_time)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($sched->end_time)->format('h:i A') }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->room }}</td>
                                <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->teacher?->name ?? 'Unassigned' }}</td>
                            </tr>
                        @empty
                            <!-- Ito ang lalabas kung walang nakitang schedule para sa seksyon niya -->
                            <tr>
                                <td colspan="6" class="py-8 px-4 text-center text-slate-500">
                                    Wala pang nakatalagang schedule para sa iyong seksyon sa ngayon.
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
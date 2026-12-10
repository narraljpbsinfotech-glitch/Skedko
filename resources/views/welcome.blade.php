<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Skedko — Class Schedule System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="3" />
                        <path d="M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-slate-900">Skedko</span>
            </a>

            @if (Route::has('login'))
                <nav class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-3.5 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-md transition-colors">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md transition-colors">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12 flex items-center">
        <div class="w-full bg-white border border-slate-200 rounded-xl p-8 sm:p-10">
            <div class="max-w-2xl">
                <span
                    class="inline-block text-xs font-semibold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                    Skedko Scheduling Platform
                </span>

                <h1 class="mt-4 text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">
                    Organize class schedules clearly with Skedko.
                </h1>

                <p class="mt-3 text-base text-slate-600 leading-relaxed">
                    A centralized class schedule system built for admins, teachers, and students to manage subjects,
                    sections, rooms, and class hours in one place.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md transition-colors">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md transition-colors">
                            Log in to Skedko
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-md transition-colors">
                                Create an Account
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                    <p class="font-semibold text-slate-900">Admin Management</p>
                    <p class="text-slate-500 mt-1">Create, update, and organize schedules, students, and teachers.</p>
                </div>
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                    <p class="font-semibold text-slate-900">Teacher Overview</p>
                    <p class="text-slate-500 mt-1">View assigned subjects, sections, rooms, and class times.</p>
                </div>
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80">
                    <p class="font-semibold text-slate-900">Student Schedule</p>
                    <p class="text-slate-500 mt-1">Check daily subjects, days, rooms, and instructors by section.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex items-center justify-between">
            <span>Skedko</span>
            <span>Class Schedule System</span>
        </div>
    </footer>

</body>

</html>
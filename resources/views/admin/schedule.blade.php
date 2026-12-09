@extends('admin.admin_master')

@section('admin')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Master Class Schedule</h2>
            <p class="text-sm text-slate-500 mt-0.5">View, edit, or remove class schedules.</p>
        </div>

        <a href="{{ route('admin.schedule.create') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-xs transition-colors">
            + Add New Schedule
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 px-4 py-3 text-sm font-medium text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="py-3.5 px-4">Subject Name</th>
                    <th class="py-3.5 px-4">Section</th>
                    <th class="py-3.5 px-4">Day</th>
                    <th class="py-3.5 px-4">Time</th>
                    <th class="py-3.5 px-4">Room</th>
                    <th class="py-3.5 px-4">Teacher</th>
                    <th class="py-3.5 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                @forelse ($schedules as $sched)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">{{ $sched->subject_name }}</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->section }}</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->day }}</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($sched->start_time)->format('h:i A') }}
                            -
                            {{ \Carbon\Carbon::parse($sched->end_time)->format('h:i A') }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->room }}</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $sched->teacher?->name ?? 'Unassigned' }}</td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.schedule.edit', $sched->id) }}" class="text-indigo-600 hover:text-indigo-800 font-medium mr-3">
                                Edit
                            </a>
                            <form action="{{ route('admin.schedule.destroy', $sched->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure to delete?')" class="text-rose-600 hover:text-rose-800 font-medium cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 px-4 text-center text-slate-500">
                            Walang schedule sa master list.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
@extends('admin.admin_master')

@section('student')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">List of Registered Students</h2>
        <p class="text-sm text-slate-500 mt-0.5">Registered student accounts and their assigned course and section.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <th class="py-3.5 px-4">Name</th>
                    <th class="py-3.5 px-4">Email</th>
                    <th class="py-3.5 px-4">Section</th>
                    <th class="py-3.5 px-4">Course</th>
                    <th class="py-3.5 px-4">Year Level</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                @forelse ($students as $student)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-slate-900 whitespace-nowrap">{{ $student->name }}</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $student->email }}</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $student->section }}</td>
                        <td class="py-3.5 px-4 text-slate-700">{{ $student->course }}</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $student->year_level }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 px-4 text-center text-slate-500">
                            No Registered Students Found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                {{ __('Skedko Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 overflow-hidden rounded-xl p-6">
                <h1 class="text-lg font-bold text-slate-900">Welcome to Skedko, {{ auth()->user()->name }}</h1>
                <p class="text-sm text-slate-600 mt-1">
                    {{ __("You're logged in to Skedko.") }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
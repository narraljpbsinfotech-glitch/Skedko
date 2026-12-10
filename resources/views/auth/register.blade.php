<x-guest-layout>
    @php
        $selectClass = 'mt-1.5 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900">Create a Skedko Account</h1>
        <p class="text-sm text-slate-500 mt-0.5">Register as a student or teacher.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" x-data="{ role: '{{ old('role', 'student') }}' }" class="space-y-4">
        @csrf

        <!-- Role -->
        <div>
            <x-input-label for="role" :value="__('Register as:')" class="text-slate-700" />
            <select name="role" id="role" x-model="role" class="{{ $selectClass }}">
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
        </div>

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" class="text-slate-700" />
            <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Student Fields -->
        <template x-if="role === 'student'">
            <div class="space-y-4 pt-1">
                <!-- Section -->
                <div>
                    <x-input-label for="section" :value="__('Section')" class="text-slate-700" />
                    <select name="section" id="section" required class="{{ $selectClass }}">
                        <option value="" disabled selected>Select Section</option>
                        <option value="1A" {{ old('section') == '1A' ? 'selected' : '' }}>1A</option>
                        <option value="1B" {{ old('section') == '1B' ? 'selected' : '' }}>1B</option>
                        <option value="1C" {{ old('section') == '1C' ? 'selected' : '' }}>1C</option>
                    </select>
                    <x-input-error :messages="$errors->get('section')" class="mt-1.5" />
                </div>

                <!-- Course -->
                <div>
                    <x-input-label for="course" :value="__('Course')" class="text-slate-700" />
                    <select name="course" id="course" required class="{{ $selectClass }}">
                        <option value="" disabled selected>Select Course</option>
                        <option value="College of Architecture and Fine Arts" {{ old('course') == 'College of Architecture and Fine Arts' ? 'selected' : '' }}>College of Architecture and Fine Arts</option>
                        <option value="College of Arts and Sciences" {{ old('course') == 'College of Arts and Sciences' ? 'selected' : '' }}>College of Arts and Sciences</option>
                        <option value="College of Business Administration" {{ old('course') == 'College of Business Administration' ? 'selected' : '' }}>College of Business Administration</option>
                        <option value="College of Computing Studies" {{ old('course') == 'College of Computing Studies' ? 'selected' : '' }}>College of Computing Studies</option>
                        <option value="College of Criminal Justice Education" {{ old('course') == 'College of Criminal Justice Education' ? 'selected' : '' }}>College of Criminal Justice Education</option>
                        <option value="College of Education" {{ old('course') == 'College of Education' ? 'selected' : '' }}>College of Education</option>
                        <option value="College of Engineering" {{ old('course') == 'College of Engineering' ? 'selected' : '' }}>College of Engineering</option>
                        <option value="College of Hospitality Management" {{ old('course') == 'College of Hospitality Management' ? 'selected' : '' }}>College of Hospitality Management</option>
                        <option value="College of Industrial Technology" {{ old('course') == 'College of Industrial Technology' ? 'selected' : '' }}>College of Industrial Technology</option>
                    </select>
                    <x-input-error :messages="$errors->get('course')" class="mt-1.5" />
                </div>

                <!-- Year Level -->
                <div>
                    <x-input-label for="year_level" :value="__('Year Level')" class="text-slate-700" />
                    <select name="year_level" id="year_level" required class="{{ $selectClass }}">
                        <option value="" disabled selected>Select Year Level</option>
                        <option value="First Year" {{ old('year_level') == 'First Year' ? 'selected' : '' }}>First Year</option>
                        <option value="Second Year" {{ old('year_level') == 'Second Year' ? 'selected' : '' }}>Second Year</option>
                        <option value="Third Year" {{ old('year_level') == 'Third Year' ? 'selected' : '' }}>Third Year</option>
                        <option value="Fourth Year" {{ old('year_level') == 'Fourth Year' ? 'selected' : '' }}>Fourth Year</option>
                    </select>
                    <x-input-error :messages="$errors->get('year_level')" class="mt-1.5" />
                </div>
            </div>
        </template>

        <!-- Teacher Fields -->
        <template x-if="role === 'teacher'">
            <div x-data="{ open: false, selectedSubjects: [] }">
                <x-input-label for="subject" :value="__('Subject')" class="text-slate-700" />
                <div class="relative mt-1.5">
                    <button type="button" @click="open = !open"
                        class="w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 rounded-md shadow-2xs flex justify-between items-center text-left focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <span x-text="selectedSubjects.length > 0 ? selectedSubjects.join(', ') : 'Select Subject(s)'" :class="selectedSubjects.length > 0 ? 'text-slate-800' : 'text-slate-400'"></span>
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false"
                        class="absolute z-50 w-full mt-1.5 bg-white border border-slate-200 shadow-lg max-h-48 rounded-lg overflow-y-auto p-2 space-y-1">
                        @foreach (['FPROG', 'GEARTAPP', 'GEPEMOVE', 'GEPURPCO', 'GEREADPH', 'GEUNDETS', 'INTCOM', 'NSTPROG'] as $subj)
                            <label class="flex items-center hover:bg-slate-50 px-2.5 py-1.5 rounded-md gap-2.5 cursor-pointer">
                                <input type="checkbox" name="subject[]" value="{{ $subj }}" x-model="selectedSubjects"
                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm text-slate-700">{{ $subj }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <x-input-error :messages="$errors->get('subject')" class="mt-1.5" />
            </div>
        </template>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-slate-700" />
            <x-text-input id="password" class="block mt-1.5 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-700" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-slate-500 pt-2 border-t border-slate-100">
            Already registered?
            <a class="font-medium text-indigo-600 hover:text-indigo-800" href="{{ route('login') }}">
                Log in
            </a>
        </p>
    </form>
</x-guest-layout>
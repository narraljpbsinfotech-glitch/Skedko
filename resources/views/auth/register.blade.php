<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" x-data="{ role: 'student' }">
        @csrf

        <!-- Role -->
        <div>
            <x-input-label for="role" :value="__('Register as:')" />
            <select name="role" id="role" x-model="role"
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Student Fields -->

        <template x-if="role === 'student'">
            <div>
                <!-- Section -->
                <div class="mt-4">
                    <x-input-label for="section" :value="__('Section')" />
                    <select name="section" id="section" required
                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="" disabled selected>Select</option>
                        <option value="1A" {{ old('section') == '1A' ? 'selected' : '' }}>1A</option>
                        <option value="1B" {{ old('section') == '1B' ? 'selected' : '' }}>1B</option>
                        <option value="1C" {{ old('section') == '1C' ? 'selected' : '' }}>1C</option>
                    </select>
                    <x-input-error :messages="$errors->get('section')" class="mt-2" />
                </div>

                <!-- Course -->
                <div class="mt-4">
                    <x-input-label for="course" :value="__('Course')" />
                    <select name="course" id="course" required
                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="" disabled selected>Select</option>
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
                    <x-input-error :messages="$errors->get('course')" class="mt-2" />
                </div>

                <!-- Year Level -->
                <div class="mt-4">
                    <x-input-label for="year_level" :value="__('Year Level')" />
                    <select name="year_level" id="year_level" required
                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="" disabled selected>Select</option>
                        <option value="First Year" {{ old('year_level') == 'First Year' ? 'selected' : '' }}>First Year
                        </option>
                        <option value="Second Year" {{ old('year_level') == 'Second Year' ? 'selected' : '' }}>Second Year
                        </option>
                        <option value="Third Year" {{ old('year_level') == 'Third Year' ? 'selected' : '' }}>Third Year
                        </option>
                        <option value="Fourth Year" {{ old('year_level') == 'Fourth Year' ? 'selected' : '' }}>Fourth Year
                        </option>
                    </select>
                    <x-input-error :messages="$errors->get('year_level')" class="mt-2" />
                </div>
            </div>
        </template>

        <!-- Teacher Fields -->
        <template x-if="role === 'teacher'">
            <div class="mt-4" x-data="{ open: false, selectedSubjects: [] }">
                <x-input-label for="subject" :value="__('Subject')" />
                <div class="relative mt-1">
                    <button type="button" @click="open = !open"
                        class="w-full mt-1 border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm px-4 py-2 bg-white flex justify-between items-center text-sm ">
                        <span x-text="selectedSubjects.length > 0 ? selectedSubjects.join(', ') : 'Select'"></span>
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false"
                        class="absolute z-50 w-full mt-2 bg-white shadow-lg max-h-44 rounded-md ring-1 ring-black ring-opacity-5 overflow-y-auto focus:outline-none text-sm p-3 space-y-2 pb-4"
                        required>
                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="FPROG" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">FPROG</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="GEARTAPP" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">GEARTAPP</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="GEPEMOVE" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">GEPEMOVE</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="GEPURPCO" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">GEPURPCO</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="GEREADPH" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">GEREADPH</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="GEUNDETS" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">GEUNDETS</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="INTCOM" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">INTCOM</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer hover:bg-gray-50 p-1 rounded gap-2">
                            <input type="checkbox" name="subject[]" value="NSTPROG1" x-model="selectedSubjects"
                                class="rounded  border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-gray-700">NSTPROG1</span>
                        </label>

                    </div>
                </div>
                <x-input-error :messages="$errors->get('subject')" class="mt-2" />
            </div>
        </template>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" x-data="{ role: 'student' }">
        @csrf

        <!-- Role -->
        <div>
            <x-input-label for="role" :value="__('Register as:')" />
            <select name="role" id="role" x-model="role" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
        </div>

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Student Fields -->
        <div x-show="role === 'student'">
            <div class="mt-4">
                <x-input-label for="section" :value="__('Section')" />
                <x-text-input id="section" class="block mt-1 w-full" type="text" name="section" :value="old('section')" />
            </div>

            <div class="mt-4">
                <x-input-label for="course" :value="__('Course')" />
                <x-text-input id="course" class="block mt-1 w-full" type="text" name="course" :value="old('course')" />
            </div>

            <div class="mt-4">
                <x-input-label for="year_level" :value="__('Year Level')" />
                <x-text-input id="year_level" class="block mt-1 w-full" type="text" name="year_level" :value="old('year_level')" />
            </div>
        </div>

        <!-- Teacher Fields -->
        <div x-show="role === 'teacher'">
            <div class="mt-4">
                <x-input-label for="subject" :value="__('Subject')" />
                <x-text-input id="subject" class="block mt-1 w-full" type="text" name="subject" :value="old('subject')" />
            </div>
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
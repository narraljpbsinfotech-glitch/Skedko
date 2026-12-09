<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')
        
        <div x-show="role === 'student'">
            <div class="mt-4">
                <x-input-label for="section" :value="__('Section')" />
                <select name="section" id="section" required class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'">
                    <option value="">Select</option>
                    <option value="1A" {{old('section') == '1A' ? 'selected' : ''}}>1A</option>
                    <option value="1B" {{old('section') == '1B' ? 'selected' : ''}}>1B</option>
                    <option value="1C" {{old('section') == '1C' ? 'selected' : ''}}>1C</option>
                </select>
                <x-input-error :messages="$errors->get('section')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="course" :value="__('Course')" />
                <select name="course" id="course" required class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'">
                    <option value="">Select</option>
                    <option value="College of Architecture and Fine Arts" {{old('course') == 'College of Architecture and Fine Arts' ? 'selected' : ''}}>College of Architecture and Fine Arts</option>
                    <option value="College of Arts and Sciences" {{old('course') == 'College of Arts and Sciences' ? 'selected' : ''}}>College of Arts and Sciences</option>
                    <option value="College of Business Administration" {{old('course') == 'College of Business Administration' ? 'selected' : ''}}>College of Business Administration</option>
                    <option value="College of Computing Studies" {{old('course') == 'College of Computing Studies' ? 'selected' : ''}}>College of Computing Studies</option>
                    <option value="College of Criminal Justice Education" {{old('course') == 'College of Criminal Justice Education' ? 'selected' : ''}}>College of Criminal Justice Education</option>
                    <option value="College of Education" {{old('course') == 'College of Education' ? 'selected' : ''}}>College of Education</option>
                    <option value="College of Engineering " {{old('course') == 'College of Engineering' ? 'selected' : ''}}>College of Engineering </option>
                    <option value="College of Hospitality Management "{{old('course') == 'College of Hospitality Management' ? 'selected' : ''}} >College of Hospitality Management </option>
                    <option value="College of Industrial Technology" {{old('course') == 'College of Industrial Technology' ? 'selected' : ''}}>College of Industrial Technology</option>
                </select>  
                <x-input-error :messages="$errors->get('course')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="year_level" :value="__('Year Level')" />
                <select name="year_level" id="year_level" required class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'">
                    <option value="">Select</option>
                    <option value="First Year" {{old('year_level') == 'First Year' ? 'selected' : ''}}>First Year</option>
                    <option value="Second Year" {{old('year_level') == 'Second Year' ? 'selected' : ''}}>Second Year</option>
                    <option value="Third Year" {{old('year_level') == 'Third Year' ? 'selected' : ''}}>Third Year</option>
                    <option value="Fourth Year" {{old('year_level') == 'Fourth Year' ? 'selected' : ''}}>Fourth Year</option>
                </select>   
                <x-input-error :messages="$errors->get('year_level')" class="mt-2" />
            </div>
        </div>

        </div>

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

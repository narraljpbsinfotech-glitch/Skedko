<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'role' => ['required', 'in:student,teacher'],
        'section' => ['nullable', 'string'],
        'course' => ['nullable', 'string'],
        'year_level' => ['nullable', 'string'],
        'subject' => ['nullable', 'string'],
    ]);

    $user = User::create(array_merge($validated, [
        'password' => Hash::make($request->password),
    ]));

    event(new Registered($user));

    Auth::login($user);

    if ($user->role === 'student') {
        return redirect()->intended('/student/dashboard');
    }

    if ($user->role === 'teacher') {
        return redirect()->intended('/teacher/dashboard');
    }

    return redirect(route('dashboard', absolute: false));
}
}
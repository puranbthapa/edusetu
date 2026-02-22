<?php

use App\Models\User;
use App\Models\Student;
use App\Models\Consultancy;
use App\Models\College;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| These routes handle user authentication. You can use Laravel Breeze
| or implement custom authentication logic here.
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            return match ($user->role) {
                'admin' => redirect()->intended(route('admin.dashboard')),
                'consultancy' => redirect()->intended(route('consultancy.dashboard')),
                'college' => redirect()->intended(route('college.dashboard')),
                default => redirect()->intended(route('student.dashboard')),
            };
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    })->name('login.post');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', function (Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:student,consultancy,college'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Create the associated role-specific record
        match ($validated['role']) {
            'student' => Student::create(['user_id' => $user->id]),
            'consultancy' => Consultancy::create(['user_id' => $user->id, 'company_name' => $validated['name']]),
            'college' => College::create(['user_id' => $user->id, 'name' => $validated['name']]),
            default => null,
        };

        Auth::login($user);

        return match ($user->role) {
            'consultancy' => redirect()->route('consultancy.dashboard'),
            'college' => redirect()->route('college.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    })->name('register.post');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

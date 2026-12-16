<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    // Display login page
    public function showLogin()
    {
        return view('auth.login');
    }


    // Process login
    public function login(Request $request)
    {
        // Validate login information
        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        // Prevent repeated login attempts
        $key = 'login:' . Str::lower($request->input('email'))
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {

            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        // Verify email and password
        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            RateLimiter::clear($key);

            // Prevent session fixation
            $request->session()->regenerate();

            // Get authenticated user
            $user = Auth::user();

            // Redirect admin
            if ($user->isAdmin()) {

                return redirect('/admin/dashboard');

            }

            // Redirect student
            return redirect('/');

        }

        // Record failed login attempt
        RateLimiter::hit($key, 60);

        // Invalid email or password
        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }


    // Display registration page
    public function showRegister()
    {
        return view('auth.register');
    }


    // Register a new student account
    public function register(Request $request)
    {
        // Validate registration information
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);

        // Create new student account
        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);

        // Only allow student registration
        $user->role = User::ROLE_STUDENT;

        $user->save();

        // Redirect to login page
        return redirect()->route('login')->with(
            'success',
            'Registration successful. Please log in to your account.'
        );
    }


    // Logout user
    public function logout(Request $request)
    {
        // Logout authenticated user
        Auth::logout();

        // Clear session data
        $request->session()->invalidate();

        // Generate a new CSRF token
        $request->session()->regenerateToken();

        // Redirect to login page
        return redirect()->route('login');
    }
}

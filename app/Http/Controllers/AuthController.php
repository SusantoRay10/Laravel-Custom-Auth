<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();  // Prevent session fixation
            return redirect()->intended('dashboard')->with('success', 'You have successfully logged in!');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');

    }

    /**
     * Handle registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',  // 'confirmed' checks password_confirmation field
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // Hash the password
        ]);

        Auth::login($user);  // Log in the new user

        return redirect('dashboard')->with('success', 'Registration successful! You are now logged in.');


    }

    /**
     * Show the dashboard.
     */
    public function dashboard(): View
    {
        return view('auth.dashboard');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();  // Invalidate session
        $request->session()->regenerateToken();  // Regenerate CSRF token

        return redirect('login')->with('success', 'You have been logged out.');
    }
}
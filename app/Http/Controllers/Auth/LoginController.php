<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $credentials = $request->validated();

        // Unique key based on email and IP address
        $key = Str::lower($request->input('email')) . '|' . $request->ip();

        // Check whether login attempts limit is exceeded
        if (RateLimiter::tooManyAttempts($key, 5)) {

            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'email' => "Too many login attempts. Try again in {$seconds} seconds."
            ])->onlyInput('email');
        }

        // Attempt login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            // Clear failed attempts after successful login
            RateLimiter::clear($key);

            $request->session()->regenerate();

            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Welcome Admin!');
            }

            return redirect()->route('home')
                ->with('success', 'Login successful!');
        }

        // Count failed login attempt (60 seconds)
        RateLimiter::hit($key, 60);

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully!');
    }
}

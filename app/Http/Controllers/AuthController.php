<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ]);

        $key = Str::lower($request->input('username'))
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {

            $seconds = RateLimiter::availableIn($key);

            return back()
                ->withErrors([
                    'username' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
                ])
                ->onlyInput('username');
        }

        if (Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {

            RateLimiter::clear($key);

            /*
             | Akun yang dinonaktifkan superadmin
             | tidak boleh masuk dashboard.
             */
            if (! auth()->user()->is_active) {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors([
                        'username' => 'Akun ini sedang dinonaktifkan. '
                            . 'Hubungi Super Admin.',
                    ])
                    ->onlyInput('username');
            }

            $request->session()->regenerate();

            return redirect()->intended(
                route('admin.dashboard')
            );
        }

        RateLimiter::hit($key, 60);

        return back()
            ->withErrors([
                'username' => 'Username atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

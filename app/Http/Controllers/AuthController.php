<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;



class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $key = 'login:' . Str::lower($request->username) . '|' . $request->ip();

        // LIMIT 5x
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak percobaan login. Coba lagi nanti.'
            ], 429);
        }

        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {

            $request->session()->regenerate();
            RateLimiter::clear($key);

            return response()->json([
                'success' => true,
                'redirect' => route('dashboard')
            ]);
        }


        RateLimiter::hit($key, 60); // 60 detik decay

        return response()->json([
            'success' => false,
            'message' => 'Username atau password salah',
        ], 401);
    }
}

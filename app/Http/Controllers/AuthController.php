<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // para mag direct each user to their specific interfaces 
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|ends_with:@gmail.com',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return match (Auth::user()->role) {
                'publisher' => redirect()->route('dashboard.publisher'),
                'editor'    => redirect()->route('dashboard.editor'),
                default     => redirect()->route('dashboard.user'),
            };
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

        // Logout
        public function logout(Request $request)
        {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login');
        }
    }
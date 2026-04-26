<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'max:72'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended();
        }

        return back()->withErrors([
            'error' => 'Incorrect email or password',
        ])->onlyInput();
    }

    public function register(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'name' => ['required', 'max:255', 'min:5'],
            'email' => ['required', 'email'],
            'password' => ['required', 'max:72', 'min:8'],
            'confirm_password' => ['required'],
        ]);

        if ($credentials['password'] != $credentials['confirm_password']) {
            return back()->withErrors([
                'password' => "Password and confirmation password do not match"
            ])->onlyInput();
        }

        if (User::where('email', $credentials['email'])->exists()) {
            return back()->withErrors([
                'email' => 'This email is already in use',
            ])->onlyInput();
        }

        User::create([
            'name' => $credentials['name'],
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
        ]);

        return redirect('/login')->with('status', 'Success! You may now log in with your credentials.');
    }
}

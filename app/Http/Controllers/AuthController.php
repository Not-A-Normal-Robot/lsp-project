<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;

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
        ])->withInput();
    }

    public function register(Request $request): RedirectResponse
    {
        try {
            $credentials = $request->validate([
                'name' => ['required', 'max:255', 'min:5'],
                'email' => ['required', 'email'],
                'password' => ['required', 'max:72', 'min:8'],
                'confirm_password' => ['required'],
            ]);
        } catch (ValidationException $e) {
            return redirect('/register')->withErrors($e->errors())->withInput();
        }

        if ($credentials['password'] != $credentials['confirm_password']) {
            return redirect('/register')->withErrors([
                'password' => "Password and confirmation password do not match"
            ])->withInput();
        }

        if (User::where(['email' => $credentials['email']])->exists()) {
            return redirect('/register')->withErrors([
                'email' => 'This email is already in use',
            ])->withInput();
        }

        User::create([
            'name' => $credentials['name'],
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
        ]);

        return redirect('/login')->with('status', 'Success! You may now log in with your credentials.');
    }
}

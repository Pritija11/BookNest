<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register new user
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/register')->with('success', 'Account created successfully!');
    }

    // Show login page
public function showLogin()
{
    return view('auth.login');
}

// Login user
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
    $request->session()->regenerate();

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard')
            ->with('success', 'Welcome to the admin dashboard!');
    }

    return redirect()->route('home')
        ->with('success', 'Welcome back to BookNest!');
}

    return back()->withErrors([
        'email' => 'The provided email or password is incorrect.',
    ])->onlyInput('email');
}
}

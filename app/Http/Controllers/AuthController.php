<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'Email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'Email' => 'Email atau password salah.',
        ])->onlyInput('Email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'Username' => ['required', 'string', 'max:255', Rule::unique('user', 'Username')],
            'Email' => ['required', 'email', 'max:255', Rule::unique('user', 'Email')],
            'NamaLengkap' => ['required', 'string', 'max:255'],
            'Alamat' => ['nullable', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'Username' => $validated['Username'],
            'Email' => $validated['Email'],
            'NamaLengkap' => $validated['NamaLengkap'],
            'Alamat' => $validated['Alamat'] ?? null,
            'Password' => $validated['password'],
            'Role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Destroy current session data and issue a fresh CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

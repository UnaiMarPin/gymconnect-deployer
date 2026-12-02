<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials =$request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Has d\'introduir el correu electrònic.',
            'email.email' => 'El format del correu no és vàlid.',
            'password.required' => 'Has d\'introduir la contrasenya.',
        ]);

        if (Auth::attempt($credentials)) {$request->session()->regenerate();

            return redirect()
                ->intended(route('reserves.index'))
                ->with('success', 'Sessió iniciada correctament com a ' . Auth::user()->name . '.');
        }

        return back()
            ->onlyInput('email')
            ->withErrors([
                'email' => 'Les credencials introduïdes no són correctes.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Sessió tancada correctament.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // Exibe o form de login
    public function showLoginForm()
    {
        return view('admin.login.index');
    }

    // Processa o login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'usuario' => 'required|exists:administrador,usuario',
            'senha'   => 'required',
        ]);

        if (Auth::guard('admin')->attempt([
            'usuario' => $credentials['usuario'],
            'senha'   => $credentials['senha']
        ])) {
            $request->session()->regenerate();
            // Leva ao intended ou ao site
            return redirect()->intended(route('admin.site.index'));
        }

        return back()->withErrors([
            'senha' => 'Credenciais inválidas.',
        ]);
    }

    // Logout do admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login.index');
    }
}

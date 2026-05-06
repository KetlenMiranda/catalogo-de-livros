<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('admin.login.index');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'usuario' => 'required|string',
            'senha'   => 'required|string',
        ]);

        // Busca admin pelo usuário
        $admin = Administrador::where('usuario', $credentials['usuario'])->first();

        // Se existir e a senha bater com o hash
        if ($admin && Hash::check($credentials['senha'], $admin->senha)) {
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();
            return redirect()->intended(route('admin.site.index'));
        }

        return back()->withErrors([
            'usuario' => 'Credenciais inválidas.',
        ])->onlyInput('usuario');
    }
}

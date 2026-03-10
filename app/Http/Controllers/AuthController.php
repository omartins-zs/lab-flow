<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Exibir o form de login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Tentar autenticar o usuário.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ]);

        // Mapeando do form name para a coluna real via Auth::attempt.
        // Como o Laravel sempre busca 'password' no array de credenciais para compará-lo via hash pelo Provider,
        // vamos alterar a chave para 'password' explicitamente pois 'getAuthPasswordName' retorna 'senha'.
        $authAttempt = Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['senha'],
        ], $request->boolean('remember'));

        if ($authAttempt) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não conferem com nossos registros.',
        ])->onlyInput('email');
    }

    /**
     * Realizar o logout do usuário.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

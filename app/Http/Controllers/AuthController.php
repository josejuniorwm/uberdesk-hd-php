<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller de Autenticação (Login e Logout).
 * Equivalente ao fluxo de formLogin / logout do Spring Security.
 */
class AuthController extends Controller
{
    /**
     * Exibe o formulário de login (GET /login).
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Processa a tentativa de login (POST /login).
     */
    public function login(Request $request): RedirectResponse
    {
        // 1. Valida os campos enviados pelo formulário (equivalente ao @Valid no Spring)
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ], [
            'email.required' => 'Informe o seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'senha.required' => 'Informe a sua senha.',
        ]);

        // 2. Tenta autenticar usando o Model Usuario configurado no config/auth.php
        $autenticado = Auth::attempt([
            'email' => $credenciais['email'],
            'password' => $credenciais['senha'],
        ], $request->boolean('lembrar'));

        if ($autenticado) {
            // 3. Regenera o ID da sessão para evitar ataques de Session Fixation
            $request->session()->regenerate();

            // Redireciona para a página pretendida ou para o dashboard
            return redirect()->intended(route('dashboard'));
        }

        // 4. Fora do if: se falhar, volta para o login mantendo o e-mail digitado
        return back()
            ->withErrors(['email' => 'E-mail ou senha inválidos.'])
            ->onlyInput('email');
    } // <-- Faltava fechar o método login() aqui!

    /**
     * Encerra a sessão do usuário autenticado (POST /logout).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalida a sessão atual e gera um novo token CSRF (boa prática de segurança)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
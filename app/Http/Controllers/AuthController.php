<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    /** Exibe o formulário de login */
    public function index(): View
    {
        return view('app.login');
    }

    /** Processa o login */
    public function login(AuthRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $remember    = (bool) $request->boolean('remember');

        if ($this->authService->attemptLogin($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Login realizado com sucesso!');
        }

        return back()
            ->withErrors(['email' => 'E-mail ou senha inválidos.'])
            ->withInput();
    }

    /** Faz logout */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logout realizado com sucesso!');
    }
}

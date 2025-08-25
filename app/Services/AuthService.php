<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class AuthService
{
    /**
     * Faz login com as credenciais informadas.
     */
    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    /**
     * Efetua o logout do usuário autenticado.
     */
    public function logout(): void
    {
        Auth::logout();
    }
}

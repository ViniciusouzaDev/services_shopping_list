<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService; // Corrigido
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService){}

    public function create()
    {
        return view('app.register');
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $this->userService->store($data); // Corrigido
        return redirect()
            ->route('user.create')
            ->with('success', 'Cadastro realizado com sucesso! Faça login para acessar o sistema.');
    }

    public function edit()
    {
        $this->userService->edit($data); // Corrigido
        return view('app.users.edit', compact('user'));
    }

    public function update(UserRequest $request)
    {
        $data = $request->validated();
        $this->userService->update($data); // Corrigido
        return redirect()
            ->route('user.edit')
            ->with('success', 'Dados atualizados com sucesso!');
    }
}

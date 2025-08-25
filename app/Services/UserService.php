<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function __construct(private User $user) {}

    public function store(array $data): User
    {
        return $this->user->create($data);
    }

    public function edit (array $data): User
    {
        return $this->user->edit($data);
    }

    public function update (array $data): User
    {
        return $this->user->update($data);
    }

}
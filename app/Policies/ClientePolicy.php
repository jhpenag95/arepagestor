<?php

namespace App\Policies;

use App\Models\Cliente;
use App\Models\User;

class ClientePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Cliente $cliente): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->esAdmin();
    }

    public function update(User $user, Cliente $cliente): bool
    {
        return $user->esAdmin();
    }

    public function delete(User $user, Cliente $cliente): bool
    {
        return $user->esAdmin();
    }

    public function restore(User $user, Cliente $cliente): bool
    {
        return $user->esAdmin();
    }

    public function forceDelete(User $user, Cliente $cliente): bool
    {
        return $user->esAdmin();
    }
}
<?php

namespace App\Policies;

use App\Models\Gasto;
use App\Models\User;

class GastoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Gasto $gasto): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Gasto $gasto): bool
    {
        return true;
    }

    public function delete(User $user, Gasto $gasto): bool
    {
        return $user->esAdmin();
    }

    public function restore(User $user, Gasto $gasto): bool
    {
        return $user->esAdmin();
    }

    public function forceDelete(User $user, Gasto $gasto): bool
    {
        return $user->esAdmin();
    }
}
<?php

namespace App\Policies;

use App\Models\Periodo;
use App\Models\User;

class PeriodoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Periodo $periodo): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Periodo $periodo): bool
    {
        return $user->esAdmin();
    }

    public function delete(User $user, Periodo $periodo): bool
    {
        return $user->esAdmin();
    }

    public function restore(User $user, Periodo $periodo): bool
    {
        return $user->esAdmin();
    }

    public function forceDelete(User $user, Periodo $periodo): bool
    {
        return $user->esAdmin();
    }
}
<?php

namespace App\Policies;

use App\Models\CompraFiada;
use App\Models\User;

class CompraFiadaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, CompraFiada $compraFiada): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, CompraFiada $compraFiada): bool
    {
        return true;
    }

    public function delete(User $user, CompraFiada $compraFiada): bool
    {
        return $user->esAdmin();
    }

    public function restore(User $user, CompraFiada $compraFiada): bool
    {
        return $user->esAdmin();
    }

    public function forceDelete(User $user, CompraFiada $compraFiada): bool
    {
        return $user->esAdmin();
    }
}

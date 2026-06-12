<?php

namespace App\Policies;

use App\Models\Pago;
use App\Models\User;

class PagoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Pago $pago): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->esAdmin();
    }

    public function update(User $user, Pago $pago): bool
    {
        return false;
    }

    public function delete(User $user, Pago $pago): bool
    {
        return false;
    }

    public function restore(User $user, Pago $pago): bool
    {
        return false;
    }

    public function forceDelete(User $user, Pago $pago): bool
    {
        return false;
    }
}
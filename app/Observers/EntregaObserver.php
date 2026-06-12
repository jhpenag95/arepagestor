<?php

namespace App\Observers;

use App\Models\Entrega;

class EntregaObserver
{
    public function creating(Entrega $entrega): void
    {
        $entrega->total = $entrega->cantidad * $entrega->precio_unitario;
    }

    public function updating(Entrega $entrega): void
    {
        $entrega->total = $entrega->cantidad * $entrega->precio_unitario;
    }
}

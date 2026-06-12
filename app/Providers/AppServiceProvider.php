<?php

namespace App\Providers;

use App\Models\Cliente;
use App\Models\CompraFiada;
use App\Models\Entrega;
use App\Models\Gasto;
use App\Models\Pago;
use App\Models\Periodo;
use App\Observers\EntregaObserver;
use App\Policies\ClientePolicy;
use App\Policies\CompraFiadaPolicy;
use App\Policies\EntregaPolicy;
use App\Policies\GastoPolicy;
use App\Policies\PagoPolicy;
use App\Policies\PeriodoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class AppServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Cliente::class    => ClientePolicy::class,
        Periodo::class    => PeriodoPolicy::class,
        Entrega::class    => EntregaPolicy::class,
        CompraFiada::class => CompraFiadaPolicy::class,
        Gasto::class      => GastoPolicy::class,
        Pago::class       => PagoPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Entrega::observe(EntregaObserver::class);
    }
}

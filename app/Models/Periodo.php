<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periodo extends Model
{
    use HasFactory;

    //$fillable: Es un arreglo que define qué atributos del modelo pueden ser asignados masivamente. Esto es importante para proteger contra asignaciones no deseadas de campos cuando se crean o actualizan registros. En este caso, los campos 'cliente_id', 'fecha_inicio', 'fecha_cierre', 'saldo_heredado' y 'estado' pueden ser asignados masivamente.
    protected $fillable = [
        'cliente_id',
        'fecha_inicio',
        'fecha_cierre',
        'saldo_heredado',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio'    => 'date',
        'fecha_cierre'    => 'date',
        'saldo_heredado'  => 'decimal:2',
    ];

    // Un periodo pertenece a un cliente
    //BelongsTo: El modelo actual (Periodo) pertenece a otro modelo (Cliente). Esto se usa para definir una relación de "pertenencia" donde el modelo actual tiene una clave foránea que apunta al modelo relacionado. Por ejemplo, un periodo pertenece a un cliente, lo que significa que cada periodo está asociado con un cliente específico.
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Un periodo tiene muchas entregas
    //HasMany: se utiliza para definir una relación de uno a muchos entre dos modelos. En este caso, un periodo puede tener muchas entregas asociadas a él.
    public function entregas(): HasMany
    {
        return $this->hasMany(Entrega::class);
    }

    // Un periodo tiene muchas compras fiadas
    public function comprasFiadas(): HasMany
    {
        return $this->hasMany(CompraFiada::class);
    }

    // Un periodo tiene muchos pagos
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    // Un periodo tiene muchos gastos
    public function gastos(): HasMany
    {
        return $this->hasMany(Gasto::class);
    }

    // ─── Cálculos del periodo ───────────────────────────────────────

    // Total acumulado de entregas
    public function totalEntregas(): float
    {
        return (float) $this->entregas()->sum('total');
    }

    // Total acumulado de compras fiadas
    public function totalComprasFiadas(): float
    {
        return (float) $this->comprasFiadas()->sum('valor');
    }

    // Total acumulado de pagos recibidos
    public function totalPagos(): float
    {
        return (float) $this->pagos()->sum('valor_recibido');
    }

    // Total acumulado de gastos
    public function totalGastos(): float
    {
        return (float) $this->gastos()->sum('valor');
    }

    // Saldo que la panadería debe actualmente
    public function saldoPendiente(): float
    {
        return $this->saldo_heredado
            + $this->totalEntregas()
            - $this->totalComprasFiadas()
            - $this->totalPagos();
    }

    // Ganancia real del periodo (pagos recibidos menos gastos)
    public function gananciaReal(): float
    {
        return $this->totalPagos() - $this->totalGastos();
    }

    // ¿El periodo está abierto?
    public function estaAbierto(): bool
    {
        return $this->estado === 'abierto';
    }
}

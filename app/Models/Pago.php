<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'periodo_id',
        'fecha',
        'valor_recibido',
        'saldo_pendiente',
        'cierra_periodo',
        'observaciones',
    ];

    protected $casts = [
        'fecha'           => 'date',
        'valor_recibido'  => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'cierra_periodo'  => 'boolean',
    ];

    // Un pago pertenece a un periodo
    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class);
    }

    // ¿Este pago cerró el periodo?
    public function cerroElPeriodo(): bool
    {
        return $this->cierra_periodo === true;
    }

    // ¿Este pago fue completo o parcial?
    public function fueParcial(): bool
    {
        return $this->saldo_pendiente > 0;
    }
}
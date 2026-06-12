<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompraFiada extends Model
{
    use HasFactory;

    protected $table = 'compras_fiadas';

    protected $fillable = [
        'periodo_id',
        'fecha',
        'concepto',
        'valor',
        'observaciones',
    ];

    protected $casts = [
        'fecha' => 'date',
        'valor' => 'decimal:2',
    ];

    // Una compra fiada pertenece a un periodo
    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class);
    }
}

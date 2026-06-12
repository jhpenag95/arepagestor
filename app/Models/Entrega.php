<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrega extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'periodo_id',
        'fecha',
        'cantidad',
        'precio_unitario',
        'total',
        'observaciones',
    ];

    protected $casts = [
        'fecha'           => 'date',
        'cantidad'        => 'integer',
        'precio_unitario' => 'decimal:2',
        'total'           => 'decimal:2',
    ];

    // Una entrega pertenece a un periodo
    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class);
    }
}

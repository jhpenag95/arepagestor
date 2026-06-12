<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gasto extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'periodo_id',
        'fecha',
        'categoria',
        'concepto',
        'valor',
        'observaciones',
    ];

    protected $casts = [
        'fecha' => 'date',
        'valor' => 'decimal:2',
    ];

    // Categorías disponibles
    const CATEGORIAS = [
        'ingredientes' => 'Ingredientes',
        'transporte'   => 'Transporte',
        'gas'          => 'Gas',
        'empaques'     => 'Empaques',
        'servicios'    => 'Servicios',
        'otros'        => 'Otros',
    ];

    // Un gasto pertenece a un periodo
    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class);
    }

    // Obtener el label legible de la categoría
    public function categoriaLabel(): string
    {
        // Retorna el label legible de la categoría o el valor original si no se encuentra en el array, ejemplo: si la categoría es 'ingredientes', retornará 'Ingredientes'. Si la categoría es 'comida', retornará 'comida'.
        return self::CATEGORIAS[$this->categoria] ?? $this->categoria;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Cliente extends Model
{
    use HasFactory;
    
    //protected: significa que las propiedades solo pueden ser accedidas desde dentro de la clase o por clases que hereden de ella.
    protected $fillable = [
        'nombre',
        'telefono',
        'direccion',
        'activo'
    ];

    //protected $casts: se utiliza para convertir automáticamente los atributos a un tipo específico cuando se accede a ellos. En este caso, el atributo 'activo' se convertirá a un valor booleano (true o false) cuando se acceda a él.
    protected $casts = [
        'activo' => 'boolean',
    ];

    // Un cliente tiene muchos periodos
    //HasMany: se utiliza para definir una relación de uno a muchos entre dos modelos. En este caso, un cliente puede tener muchos periodos asociados a él.
    public function periodos(): HasMany
    {
        return $this->hasMany(Periodo::class);
    }

    // Obtener solo el periodo actualmente abierto
    //HasOne: se utiliza para definir una relación de uno a uno entre dos modelos. En este caso, un cliente tiene un periodo activo (abierto) asociado a él.
    public function periodoActivo(): HasOne
    {
        return $this->hasOne(Periodo::class)->where('estado', 'abierto');
    }
}

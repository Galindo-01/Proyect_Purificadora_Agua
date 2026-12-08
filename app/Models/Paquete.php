<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paquete extends Model
{
<<<<<<< HEAD
=======
    /** @use HasFactory<\Database\Factories\PaqueteFactory> */
>>>>>>> origin/pruebas
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'duracion',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

<<<<<<< HEAD
    
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'paquete_producto')
            ->withPivot('cantidad');
    }

    
=======
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'paquete_producto')->withPivot('cantidad');
    }

>>>>>>> origin/pruebas
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> origin/pruebas

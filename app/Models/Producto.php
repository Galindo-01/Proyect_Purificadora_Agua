<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
     protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'capacidad_litros',
        'precio_venta',
        'costo_produccion',
        'existencia',
        'stock_minimo',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

   
    public function pedidos(): BelongsToMany
    {
        return $this->belongsToMany(Pedido::class, 'pedido_producto')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }

    
    public function paquetes(): BelongsToMany
    {
        return $this->belongsToMany(Paquete::class, 'paquete_producto')
            ->withPivot('cantidad');
    }
}

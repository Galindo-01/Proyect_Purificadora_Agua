<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;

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

    public function clientes(): BelongsToMany
    {
        return $this->belongsToMany(Cliente::class, 'cliente_producto', 'producto_id', 'cliente_id');
    }
}

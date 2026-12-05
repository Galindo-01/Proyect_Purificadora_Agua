<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Pedido extends Model
{
    /** @use HasFactory<\Database\Factories\PedidoFactory> */
    use HasFactory;

    const ESTADOS = ['Pendiente', 'Confirmado', 'En preparación', 'En distribución', 'Entregado', 'Cancelado'];

    protected $fillable = ['cliente_id', 'paquete_id', 'numero_pedido', 'fecha_pedido',
        'fecha_entrega', 'direccion_entrega', 'subtotal', 'descuento', 'total',
        'estado', 'observaciones'];

    protected $casts = ['fecha_pedido' => 'date', 'fecha_entrega' => 'date'];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function paquete(): BelongsTo
    {
        return $this->belongsTo(Paquete::class);
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'pedido_producto')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    public function getTotalPagadoAttribute()
    {
        return $this->pagos->sum('monto');
    }

    public function getSaldoPendienteAttribute()
    {
        return round($this->total - $this->total_pagado, 2);
    }
}

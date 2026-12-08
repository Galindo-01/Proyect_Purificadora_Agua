<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
   

    protected $fillable = [
        'cliente_id',
        'paquete_id',
        'numero_pedido',
        'fecha_pedido',
        'fecha_entrega',
        'direccion_entrega',
        'subtotal',
        'descuento',
        'total',
        'estado',
        'observaciones',
    ];

    
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    
    public function paquete(): BelongsTo
    {
        return $this->belongsTo(Paquete::class);
    }

    
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'pedido_producto')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }

    
    protected function montoPagado(): Attribute
    {
        return Attribute::make(get: fn () => $this->pagos()->sum('monto'));
    }

    protected function saldo(): Attribute
    {
        return Attribute::make(get: fn () => $this->total - $this->monto_pagado);
    }
}


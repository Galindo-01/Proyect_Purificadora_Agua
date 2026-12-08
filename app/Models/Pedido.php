<?php

<<<<<<< HEAD


namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
=======
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
>>>>>>> origin/pruebas
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
<<<<<<< HEAD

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

    
=======
use Illuminate\Support\Facades\DB;

class Pedido extends Model
{
    use HasFactory;

    // los estados posibles de un pedido
    const ESTADOS = ['Pendiente', 'Confirmado', 'En preparación', 'En distribución', 'Entregado', 'Cancelado'];

    protected $fillable = [
        'cliente_id', 'paquete_id', 'numero_pedido', 'fecha_pedido',
        'fecha_entrega', 'direccion_entrega', 'subtotal', 'descuento',
        'total', 'estado', 'observaciones',
    ];

    // lee fechas como formato fecha
    protected $casts = [
        'fecha_pedido'  => 'date',
        'fecha_entrega' => 'date',
    ];


    // Un pedido pertenece a un cliente
>>>>>>> origin/pruebas
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

<<<<<<< HEAD
    
=======
    // Un pedido puede venir de un paquete
>>>>>>> origin/pruebas
    public function paquete(): BelongsTo
    {
        return $this->belongsTo(Paquete::class);
    }

<<<<<<< HEAD
    
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    
=======
    // Un pedido tiene muchos productos
>>>>>>> origin/pruebas
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'pedido_producto')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }

<<<<<<< HEAD
    
    protected function montoPagado(): Attribute
    {
        return Attribute::make(get: fn () => $this->pagos()->sum('monto'));
    }

    protected function saldo(): Attribute
    {
        return Attribute::make(get: fn () => $this->total - $this->monto_pagado);
    }
}

=======
    // Un pedido tiene muchos pagos
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }


    // se calcula el total pagado
    public function getTotalPagadoAttribute()
    {
        return $this->pagos->sum('monto');
    }

    // se calcula el saldo pendiente
    public function getSaldoPendienteAttribute()
    {
        return round($this->total - $this->total_pagado, 2);
    }

    // creamos producto

    public static function registrar(array $datos, array $productos = [], $paqueteId = null)
    {
        return DB::transaction(function () use ($datos, $productos, $paqueteId) {

            // listamos productos del pedido
            $lineas = [];
            $descuentoPaquete = 0;

            // si eligen paquete se añaden sus prodcutos
            if ($paqueteId) {
                $paquete = Paquete::with('productos')->findOrFail($paqueteId);
                $precioNormal = 0;

                foreach ($paquete->productos as $producto) {
                    $id = $producto->id;
                    $cantidad = $producto->pivot->cantidad;

                    if (isset($lineas[$id])) {
                        $lineas[$id] = $lineas[$id] + $cantidad;
                    } else {
                        $lineas[$id] = $cantidad;
                    }

                    $precioNormal = $precioNormal + ($cantidad * $producto->precio_venta);
                }

                if ($precioNormal > $paquete->precio) {
                    $descuentoPaquete = $precioNormal - $paquete->precio;
                }
            }

            // agregamos productos sueltos
            foreach ($productos as $item) {
                $id = $item['producto_id'];
                $cantidad = $item['cantidad'];

                if (isset($lineas[$id])) {
                    $lineas[$id] = $lineas[$id] + $cantidad;
                } else {
                    $lineas[$id] = $cantidad;
                }
            }

            // sacamos precios de bd
            $catalogo = Producto::whereIn('id', array_keys($lineas))->get()->keyBy('id');

            $detalle = [];
            $subtotal = 0;

            foreach ($lineas as $id => $cantidad) {
                $precio = $catalogo[$id]->precio_venta;
                $subtotalLinea = $cantidad * $precio;

                $detalle[$id] = [
                    'cantidad'        => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal'        => $subtotalLinea,
                ];

                $subtotal = $subtotal + $subtotalLinea;
            }

            // calcula el descunento
            $descuentoManual = 0;
            if (isset($datos['descuento'])) {
                $descuentoManual = (float) $datos['descuento'];
            }

            $descuento = $descuentoPaquete + $descuentoManual;

            if ($descuento > $subtotal) {
                $descuento = $subtotal;
            }

            // fecha y extras
            $fechaPedido = now()->toDateString();
            if (!empty($datos['fecha_pedido'])) {
                $fechaPedido = $datos['fecha_pedido'];
            }

            $fechaEntrega = null;
            if (!empty($datos['fecha_entrega'])) {
                $fechaEntrega = $datos['fecha_entrega'];
            }

            $observaciones = null;
            if (!empty($datos['observaciones'])) {
                $observaciones = $datos['observaciones'];
            }

            // guardar el pedido
            $pedido = self::create([
                'cliente_id'        => $datos['cliente_id'],
                'paquete_id'        => $paqueteId,
                'numero_pedido'     => 'TMP-' . uniqid(),
                'fecha_pedido'      => $fechaPedido,
                'fecha_entrega'     => $fechaEntrega,
                'direccion_entrega' => $datos['direccion_entrega'],
                'subtotal'          => $subtotal,
                'descuento'         => $descuento,
                'total'             => $subtotal - $descuento,
                'estado'            => 'Pendiente',
                'observaciones'     => $observaciones,
            ]);

            // numero final del pedido
            $pedido->update([
                'numero_pedido' => 'PED-' . now()->year . '-' . str_pad($pedido->id, 4, '0', STR_PAD_LEFT),
            ]);

            // guardar las lineas del pedido
            $pedido->productos()->attach($detalle);

            return $pedido;
        });
    }
}
>>>>>>> origin/pruebas

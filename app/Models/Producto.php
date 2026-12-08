<?php

namespace App\Models;

<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
>>>>>>> origin/pruebas
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
<<<<<<< HEAD
     protected $fillable = [
=======
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;

    protected $fillable = [
>>>>>>> origin/pruebas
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

<<<<<<< HEAD
   
=======
    public function paquetes(): BelongsToMany
    {
        return $this->belongsToMany(Paquete::class, 'paquete_producto')->withPivot('cantidad');
    }

>>>>>>> origin/pruebas
    public function pedidos(): BelongsToMany
    {
        return $this->belongsToMany(Pedido::class, 'pedido_producto')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal');
    }
<<<<<<< HEAD

    
    public function paquetes(): BelongsToMany
    {
        return $this->belongsToMany(Paquete::class, 'paquete_producto')
            ->withPivot('cantidad');
    }
=======
>>>>>>> origin/pruebas
}

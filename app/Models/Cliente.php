<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'tipo_cliente',
        'identidad',
        'telefono',
        'correo_electronico',
        'direccion',
        'nombre_empresa',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];


    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}

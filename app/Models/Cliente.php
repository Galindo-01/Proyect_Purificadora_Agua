<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    /** @use HasFactory<\Database\Factories\ClienteFactory> */
    use HasFactory;

>>>>>>> origin/pruebas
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

<<<<<<< HEAD

    public function pedidos()
=======
    public function pedidos(): HasMany
>>>>>>> origin/pruebas
    {
        return $this->hasMany(Pedido::class);
    }
}

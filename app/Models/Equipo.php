<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
<<<<<<< HEAD
    use HasFactory;


    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'codigo',
        'cantidad_total',
        'cantidad_disponible',
        'fecha_adquisicion',
        'estado',
    ];
}
=======
    /** @use HasFactory<\Database\Factories\EquipoFactory> */
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'categoria',
        'descripcion',
        'fecha_adquisicion',
        'cantidad_total',
        'cantidad_disponible',
        'estado',

    ];
}
>>>>>>> origin/pruebas

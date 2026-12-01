<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = [
        'pedido', 'fecha_pago', 'monto', 'metodo_pago', 'referencias', 'observacion',
    ];

    protected $casts = ['fecha_pago', => 'date'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}

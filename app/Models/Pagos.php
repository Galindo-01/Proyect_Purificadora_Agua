<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Pedido;


class Pago extends Model
{
    protected $fillable = [
        'pedido_id', 'fecha_pago', 'monto', 'metodo_pago', 'referencias', 'observacion',
    ];

    protected $casts = [ 'fecha_pago' => 'date'];

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }
}

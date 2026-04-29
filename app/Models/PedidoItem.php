<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['pedido_id', 'producto_id', 'name', 'price', 'qty'];

    protected $casts = [
        'price' => 'float',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}

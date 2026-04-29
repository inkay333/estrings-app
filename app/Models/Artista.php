<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artista extends Model
{
    protected $fillable = ['name', 'img', 'desc', 'bio'];

    // El gear del artista: productos que usa
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'artista_producto', 'artista_id', 'producto_id');
    }
}

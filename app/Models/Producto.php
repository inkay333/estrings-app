<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['name', 'price', 'type', 'desc', 'descripcion', 'img'];

    protected $casts = [
        'price' => 'float',
    ];

    // Un producto puede ser usado por varios artistas (gear)
    public function artistas()
    {
        return $this->belongsToMany(Artista::class, 'artista_producto', 'producto_id', 'artista_id');
    }
}

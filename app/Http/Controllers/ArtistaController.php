<?php

namespace App\Http\Controllers;

use App\Models\Artista;

class ArtistaController extends Controller
{
    // GET /api/artistas — lista pública
    public function index()
    {
        // Incluimos los productos (gear) de cada artista
        return response()->json(Artista::with('productos')->get());
    }

    // GET /api/artistas/{id} — detalle con gear
    public function show($id)
    {
        $artista = Artista::with('productos')->findOrFail($id);
        return response()->json($artista);
    }
}

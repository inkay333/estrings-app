<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;

class ProductoController extends Controller
{
    // GET /api/productos — lista pública para el frontend
    public function index()
    {
        return response()->json(Producto::all());
    }

    // GET /api/productos/{id} — detalle de un producto
    public function show($id)
    {
        return response()->json(Producto::findOrFail($id));
    }

    // POST /api/admin/productos — crear producto (solo Admin)
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'type'        => 'required|in:Guitarra,Bajo,Amplificador,Pedal',
            'desc'        => 'required|string|max:255',
            'descripcion' => 'required|string',
            'img'         => 'nullable|string|max:500',
        ]);

        $producto = Producto::create($validated);
        return response()->json($producto, 201);
    }

    // PUT /api/admin/productos/{id} — editar producto (solo Admin)
    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $producto = Producto::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'type'        => 'required|in:Guitarra,Bajo,Amplificador,Pedal',
            'desc'        => 'nullable|string|max:255',
            'descripcion' => 'required|string',
            'img'         => 'nullable|string|max:500',
        ]);

        $producto->update($validated);
        return response()->json($producto);
    }

    // DELETE /api/admin/productos/{id} — eliminar producto (solo Admin)
    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $producto = Producto::findOrFail($id);
        $producto->delete();
        return response()->json(['message' => 'Producto eliminado']);
    }
}

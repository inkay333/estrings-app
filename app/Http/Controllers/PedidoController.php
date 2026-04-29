<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoItem;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    // GET /api/admin/pedidos — todos los pedidos (solo Admin)
    public function index()
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $pedidos = Pedido::with('items')->orderBy('created_at', 'desc')->get();
        return response()->json($pedidos);
    }

    // GET /api/admin/pedidos/{id} — detalle de un pedido (solo Admin)
    public function show($id)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $pedido = Pedido::with('items')->findOrFail($id);
        return response()->json($pedido);
    }

    // GET /api/mis-pedidos — pedidos del usuario autenticado
    public function misPedidos()
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'No autenticado'], 401);
        }
        $pedidos = Pedido::with('items')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($pedidos);
    }

    // POST /api/pedidos — crear pedido desde el checkout
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $validated = $request->validate([
            'cliente_nombre'  => 'required|string|max:100',
            'total'           => 'required|numeric|min:0',
            'direccion_envio' => 'required|string|max:300',
            'fecha'           => 'required|date',
            'items'           => 'required|array|min:1',
            'items.*.producto_id' => 'required|integer|exists:productos,id',
            'items.*.name'    => 'required|string|max:150',
            'items.*.price'   => 'required|numeric|min:0',
            'items.*.qty'     => 'required|integer|min:1',
        ]);

        $pedido = Pedido::create([
            'user_id'         => Auth::id(),
            'cliente_nombre'  => $validated['cliente_nombre'],
            'total'           => $validated['total'],
            'estado'          => 'en preparación',
            'direccion_envio' => $validated['direccion_envio'],
            'fecha'           => $validated['fecha'],
        ]);

        foreach ($validated['items'] as $item) {
            PedidoItem::create([
                'pedido_id'   => $pedido->id,
                'producto_id' => $item['producto_id'],
                'name'        => $item['name'],
                'price'       => $item['price'],
                'qty'         => $item['qty'],
            ]);
        }

        return response()->json($pedido->load('items'), 201);
    }

    // PUT /api/admin/pedidos/{id}/estado — cambiar estado (solo Admin)
    public function updateEstado(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $pedido = Pedido::findOrFail($id);
        $validated = $request->validate([
            'estado' => 'required|in:en preparación,enviado,compra finalizada'
        ]);

        $pedido->update($validated);
        return response()->json($pedido);
    }
}

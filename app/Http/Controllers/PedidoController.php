<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array'
        ]);

        // Calculamos el total desde el backend por seguridad
        $total = collect($request->items)->sum(function($item) {
            return $item['precio'] * $item['cantidad'];
        });

        $pedido = new Pedido();
        $pedido->user_id = $request->user()->id; // Usuario autenticado
        $pedido->total = $total;
        $pedido->items = json_encode($request->items);
        $pedido->save();

        return response()->json(['message' => 'Pedido guardado con éxito']);
    }
}
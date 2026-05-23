<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Pedido;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('cliente', 'productos')->get();
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $productos = Producto::all();

        return view('pedidos.create', compact('clientes', 'productos'));
    }

public function store(Request $request)
{
    // 1. Validar que al menos se haya seleccionado un cliente
    $request->validate([
        'cliente_id' => 'required|exists:clientes,id',
    ]);

    // 2. Crear el pedido con valores iniciales
    $pedido = Pedido::create([
        'cliente_id' => $request->cliente_id,
        'fecha'      => now(),
        'estado'     => 'Pendiente',
        'total'      => 0 
    ]);

    $total = 0;

    // 3. Recorrer el arreglo de productos que viene de React
    foreach ($request->input('productos', []) as $producto_id => $cantidad) {
        
        if (!$cantidad || $cantidad <= 0) {
            continue;
        }

        $producto = Producto::find($producto_id);
        if (!$producto) {
            continue;
        }

        $subtotal = $cantidad * $producto->precio;
        $total += $subtotal;

        // Guardar en la tabla intermedia incluyendo el precio
        $pedido->productos()->attach($producto_id, [
            'cantidad' => $cantidad,
            'precio'   => $producto->precio 
        ]);
    }

    // 4. Actualizar el total real del pedido
    $pedido->update(['total' => $total]);

    // 🌟 LA CLAVE DE LA API: Retornar un JSON de éxito con estado 201 (Creado)
    return response()->json([
        'message' => 'Pedido creado con éxito en el sistema.',
        'pedido_id' => $pedido->id,
        'total' => $total
    ], 201);
}
    public function edit($id)
    {
        $pedido = Pedido::findOrFail($id);
        $clientes = Cliente::all();
        $productos = Producto::all();

        return view('pedidos.edit', compact('pedido', 'clientes', 'productos'));
    }

    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $pedido->update([
            'cliente_id' => $request->cliente_id,
            'estado' => $request->estado,
        ]);

        $pedido->productos()->detach();

        $total = 0;

        foreach ($request->input('productos', []) as $producto_id => $cantidad) {

            if (!$cantidad || $cantidad <= 0) continue;

            $producto = Producto::find($producto_id);
            if (!$producto) continue;

            $subtotal = $cantidad * $producto->precio;
            $total += $subtotal;

            $pedido->productos()->attach($producto_id, [
                'cantidad' => $cantidad,
                'precio'   => $producto->precio
            ]);
        }

        $pedido->update(['total' => $total]);

        return redirect()->route('pedidos.index')->with('success', 'Pedido actualizado');
    }

    public function destroy($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->delete();

        return redirect()->route('pedidos.index');
    }




public function listarProductos($id)
{
    $pedido = Pedido::with('productos')->findOrFail($id);

    $productos = $pedido->productos->map(function ($producto) {
        return [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => $producto->precio,
            'stock' => $producto->stock,
            'cantidad' => $producto->pivot->cantidad
        ];
    });

    return response()->json($productos, 200, [], JSON_PRETTY_PRINT);
}




public function agregarProducto(Request $request, $id)
{
    $pedido = Pedido::findOrFail($id);

    $producto = Producto::findOrFail($request->producto_id);

    // VALIDAR STOCK
    if ($producto->stock < $request->cantidad) {
        return response()->json([
            'error' => 'Stock insuficiente'
        ], 400);
    }

    // AGREGAR PRODUCTO
    $pedido->productos()->syncWithoutDetaching([
        $request->producto_id => ['cantidad' => $request->cantidad]
    ]);

    // RECARGAR RELACIÓN
    $pedido->load('productos');

    // CALCULAR TOTAL
    $total = $pedido->productos->sum(function ($producto) {
        return $producto->precio * $producto->pivot->cantidad;
    });

    // GUARDAR TOTAL
    $pedido->total = $total;
    $pedido->save();

    //return response()->json([
        //'message' => 'Producto agregado correctamente',
        //'total' => $total
    //return response()->json([
        //$pedido->productos->makeHidden('pivot')
    return response()->json($pedido->productos, 200, [], JSON_PRETTY_PRINT);
        
    //]);
}
}
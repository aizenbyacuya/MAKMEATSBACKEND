<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dispatch;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;

class DispatchController extends Controller
{
    public function index()
    {
        $despachos = Dispatch::with('pedidos')->get();
        
        //return DispatchResource::collection($despachos);
        return view('despachos.index', compact('despachos'));
    }

    public function create()
    {
        $pedidos = Pedido::where('estado', 'pendiente')->get();
        return view('despachos.crear', compact('pedidos'));
    }

    public function store(Request $request)
    {
        $pedidos = $request->pedidos;

        if (!$pedidos) {
            return back()->with('error', 'Debes seleccionar pedidos');
        }

        $yaAsignados = DB::table('dispatch_pedido')
            ->whereIn('pedido_id', $pedidos)
            ->exists();

        if ($yaAsignados) {
            return back()->with('error', 'Pedidos ya asignados');
        }

        $ultimo = Dispatch::latest()->first();
        $numero = $ultimo ? ((int) substr($ultimo->codigo, 2)) + 1 : 1;

        $codigo = 'D-' . str_pad($numero, 3, '0', STR_PAD_LEFT);

        $dispatch = Dispatch::create([
            'codigo' => $codigo,
            'fecha'  => now()
        ]);

        $dispatch->pedidos()->attach($pedidos);

        Pedido::whereIn('id', $pedidos)
            ->update(['estado' => 'en_despacho']);

        //return redirect('/despachos');
        return redirect('/despachos')->with('success', 'Despacho creado 🚚');
    }
    public function destroy($id)
{
    $dispatch = Dispatch::findOrFail($id);

    // 🔄 devolver pedidos a pendiente
    foreach ($dispatch->pedidos as $pedido) {
        $pedido->update(['estado' => 'pendiente']);
    }

    // ❌ eliminar relación
    $dispatch->pedidos()->detach();

    // ❌ eliminar despacho
    $dispatch->delete();

    return redirect('/despachos')->with('success', 'Despacho eliminado');
}
public function show($id)
{
    $despacho = Dispatch::with('pedidos')->findOrFail($id);

    return view('despachos.show', compact('despacho'));
}
public function entregar($id)
{
    $dispatch = Dispatch::with('pedidos')->findOrFail($id);

    // cambiar estado del despacho
    $dispatch->update([
        'estado' => 'entregado'
    ]);

    // cambiar estado de los pedidos
    foreach ($dispatch->pedidos as $pedido) {
        $pedido->update([
            'estado' => 'entregado'
        ]);
    }

    return redirect('/despachos')->with('success', 'Despacho entregado 🚚');
}
}
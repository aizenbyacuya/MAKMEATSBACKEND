<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    // Laragon por defecto busca la tabla 'pedidos' en plural, pero es buena práctica declararla explícitamente:
    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id',
        'fecha',
        'total',
        'estado'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class)
   
                   // ->withPivot('cantidad', 'precio');
                     ->withPivot('cantidad')
                    ->withTimestamps();
    }

    /**
     * Relación con los Despachos.
     * Nota: Si en la migración de Dispatch usamos un "pedido_id" (Un pedido tiene un despacho), 
     * lo ideal es usar hasMany o hasOne. Pero si tu lógica requiere una tabla intermedia muchos a muchos,
     * se deja tal cual como la necesitas abajo:
     */
    public function dispatches()
    {
        return $this->belongsToMany(Dispatch::class, 'dispatch_pedido');
    }
}
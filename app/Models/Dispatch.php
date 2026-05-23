<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    protected $fillable = ['codigo', 'fecha'];

    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class, 'dispatch_pedido');
    }
}
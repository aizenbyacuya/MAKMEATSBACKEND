<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('dispatch_pedido', function (Blueprint $table) {
        $table->id();

        $table->foreignId('dispatch_id')
              ->constrained('dispatches')
              ->onDelete('cascade');

        $table->foreignId('pedido_id')
              ->constrained('pedidos')
              ->onDelete('cascade');
            
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatch_pedido');
    }
};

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
    Schema::table('pedidos', function (Blueprint $table) {
        $table->unsignedBigInteger('producto_id')->nullable();

        $table->foreign('producto_id')
              ->references('id')
              ->on('productos')
              ->onDelete('set null');
    });
}

public function down()
{
    Schema::table('pedidos', function (Blueprint $table) {
        $table->dropForeign(['producto_id']);
        $table->dropColumn('producto_id');
    });
}
};

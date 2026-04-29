<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedido_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->string('name', 150);        // Snapshot del nombre del producto
            $table->decimal('price', 8, 2);     // Snapshot del precio en el momento de compra
            $table->unsignedInteger('qty');     // Cantidad
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_items');
    }
};

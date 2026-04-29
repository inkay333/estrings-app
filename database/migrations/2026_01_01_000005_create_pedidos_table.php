<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('cliente_nombre', 100);   // Snapshot del nombre en el momento de compra
            $table->decimal('total', 8, 2);
            $table->enum('estado', ['en preparación', 'enviado', 'compra finalizada'])
                  ->default('en preparación');
            $table->string('direccion_envio', 300);
            $table->date('fecha');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->decimal('price', 8, 2);
            $table->enum('type', ['Guitarra', 'Bajo', 'Amplificador', 'Pedal']);
            $table->string('desc', 255);           // Descripción corta (tarjetas)
            $table->text('descripcion');           // Descripción larga (detalle)
            $table->string('img', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};

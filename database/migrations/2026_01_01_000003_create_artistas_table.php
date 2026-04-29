<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artistas', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('img', 500)->nullable();  // Ruta/URL foto del artista
            $table->string('desc', 255);             // Descripción corta (tarjeta)
            $table->text('bio');                     // Biografía musical completa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artistas');
    }
};

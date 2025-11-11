<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('anuncios', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('contenido');
            $table->date('fecha_publicacion');
            $table->boolean('activo')->default(true);
            $table->foreignId('creado_por')->constrained('usuarios')->onDelete('cascade');
            $table->timestamps();
            
            // Índices para consultas frecuentes
            $table->index('activo');
            $table->index('fecha_publicacion');
            $table->index('creado_por');
        });
    }

    public function down()
    {
        Schema::dropIfExists('anuncios');
    }
};
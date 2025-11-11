<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contenido', function (Blueprint $table) {
            $table->id();
            $table->string('seccion')->unique()->comment('mision, vision, contacto');
            $table->text('contenido');
            $table->foreignId('actualizado_por')->constrained('usuarios')->onDelete('cascade');
            $table->timestamp('updated_at');
            
            // Índice único para la sección
            $table->index('seccion');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contenido');
    }
};
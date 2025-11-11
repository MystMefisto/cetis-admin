<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_completo');
            $table->string('email');
            $table->string('telefono');
            $table->integer('semestre');
            $table->string('especialidad');
            $table->enum('turno', ['matutino', 'vespertino']);
            $table->enum('estatus', ['pendiente', 'aprobada', 'rechazada'])->default('pendiente');
            $table->foreignId('validado_por')->nullable()->constrained('usuarios')->onDelete('set null');
            $table->timestamps();
            
            // Índices para búsquedas frecuentes
            $table->index('estatus');
            $table->index('validado_por');
        });
    }

    public function down()
    {
        Schema::dropIfExists('solicitudes');
    }
};
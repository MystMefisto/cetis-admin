<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Ejecutar seeders en orden
        // IMPORTANTE: El orden importa por las relaciones
        $this->call([
            UsuarioSeeder::class,      // Primero usuarios
            GrupoSeeder::class,         // Luego grupos
            HorarioSeeder::class,       // Horarios (dependen de grupos)
            SolicitudSeeder::class,     // Solicitudes (dependen de usuarios)
            AnuncioSeeder::class,       // Anuncios (dependen de usuarios)
            ContenidoSeeder::class,     // Contenido (depende de usuarios)
        ]);
    }
}
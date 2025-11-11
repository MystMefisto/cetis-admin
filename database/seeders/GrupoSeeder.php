<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grupo;

class GrupoSeeder extends Seeder
{
    public function run()
    {
        $grupos = [
            // Primer semestre
            [
                'nombre' => '1A-Programacion',
                'semestre' => 1,
                'especialidad' => 'Programación',
                'turno' => 'matutino'
            ],
            [
                'nombre' => '1B-Programacion',
                'semestre' => 1,
                'especialidad' => 'Programación',
                'turno' => 'vespertino'
            ],
            [
                'nombre' => '1A-Contabilidad',
                'semestre' => 1,
                'especialidad' => 'Contabilidad',
                'turno' => 'matutino'
            ],
            
            // Segundo semestre
            [
                'nombre' => '2A-Programacion',
                'semestre' => 2,
                'especialidad' => 'Programación',
                'turno' => 'matutino'
            ],
            [
                'nombre' => '2B-Programacion',
                'semestre' => 2,
                'especialidad' => 'Programación',
                'turno' => 'vespertino'
            ],
            
            // Tercer semestre
            [
                'nombre' => '3A-Programacion',
                'semestre' => 3,
                'especialidad' => 'Programación',
                'turno' => 'matutino'
            ],
            [
                'nombre' => '3A-Administracion',
                'semestre' => 3,
                'especialidad' => 'Administración',
                'turno' => 'vespertino'
            ],
            
            // Cuarto semestre
            [
                'nombre' => '4A-Programacion',
                'semestre' => 4,
                'especialidad' => 'Programación',
                'turno' => 'matutino'
            ],
            
            // Quinto semestre
            [
                'nombre' => '5A-Programacion',
                'semestre' => 5,
                'especialidad' => 'Programación',
                'turno' => 'matutino'
            ],
            [
                'nombre' => '5A-Contabilidad',
                'semestre' => 5,
                'especialidad' => 'Contabilidad',
                'turno' => 'vespertino'
            ],
            
            // Sexto semestre
            [
                'nombre' => '6A-Programacion',
                'semestre' => 6,
                'especialidad' => 'Programación',
                'turno' => 'matutino'
            ],
            [
                'nombre' => '6A-Administracion',
                'semestre' => 6,
                'especialidad' => 'Administración',
                'turno' => 'vespertino'
            ],
        ];

        foreach ($grupos as $grupo) {
            Grupo::create($grupo);
        }
    }
}
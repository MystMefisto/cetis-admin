<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Horario;
use App\Models\Grupo;

class HorarioSeeder extends Seeder
{
    public function run()
    {
        // Obtener grupos de ejemplo
        $grupo1A = Grupo::where('nombre', '1A-Programacion')->first();
        $grupo2A = Grupo::where('nombre', '2A-Programacion')->first();
        $grupo3A = Grupo::where('nombre', '3A-Programacion')->first();

        // Horarios para 1A-Programacion (Matutino)
        $horarios1A = [
            [
                'grupo_id' => $grupo1A->id,
                'materia' => 'Introducción a la Programación',
                'profesor' => 'Roberto López Fernández',
                'dia_semana' => 'lunes',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Lab-101'
            ],
            [
                'grupo_id' => $grupo1A->id,
                'materia' => 'Matemáticas I',
                'profesor' => 'Ana Patricia Morales',
                'dia_semana' => 'lunes',
                'hora_inicio' => '09:00',
                'hora_fin' => '11:00',
                'aula' => 'Aula-205'
            ],
            [
                'grupo_id' => $grupo1A->id,
                'materia' => 'Inglés Técnico',
                'profesor' => 'Jorge Alberto Ruiz',
                'dia_semana' => 'martes',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Aula-203'
            ],
            [
                'grupo_id' => $grupo1A->id,
                'materia' => 'Introducción a la Programación',
                'profesor' => 'Roberto López Fernández',
                'dia_semana' => 'miercoles',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Lab-101'
            ],
            [
                'grupo_id' => $grupo1A->id,
                'materia' => 'Lógica Computacional',
                'profesor' => 'Laura Gabriela Torres',
                'dia_semana' => 'jueves',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Lab-102'
            ],
            [
                'grupo_id' => $grupo1A->id,
                'materia' => 'Ética Profesional',
                'profesor' => 'Miguel Ángel Herrera',
                'dia_semana' => 'viernes',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Aula-201'
            ],
        ];

        // Horarios para 2A-Programacion (Matutino)
        $horarios2A = [
            [
                'grupo_id' => $grupo2A->id,
                'materia' => 'Programación Orientada a Objetos',
                'profesor' => 'Carmen Rosa Flores',
                'dia_semana' => 'lunes',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Lab-103'
            ],
            [
                'grupo_id' => $grupo2A->id,
                'materia' => 'Base de Datos I',
                'profesor' => 'Fernando Javier Mendoza',
                'dia_semana' => 'lunes',
                'hora_inicio' => '09:00',
                'hora_fin' => '11:00',
                'aula' => 'Lab-104'
            ],
            [
                'grupo_id' => $grupo2A->id,
                'materia' => 'Matemáticas II',
                'profesor' => 'Ana Patricia Morales',
                'dia_semana' => 'martes',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Aula-205'
            ],
            [
                'grupo_id' => $grupo2A->id,
                'materia' => 'Estructuras de Datos',
                'profesor' => 'Patricia Isabel Castro',
                'dia_semana' => 'miercoles',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Lab-103'
            ],
        ];

        // Horarios para 3A-Programacion (Matutino)
        $horarios3A = [
            [
                'grupo_id' => $grupo3A->id,
                'materia' => 'Desarrollo Web',
                'profesor' => 'Roberto López Fernández',
                'dia_semana' => 'lunes',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Lab-105'
            ],
            [
                'grupo_id' => $grupo3A->id,
                'materia' => 'Base de Datos II',
                'profesor' => 'Fernando Javier Mendoza',
                'dia_semana' => 'martes',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Lab-104'
            ],
            [
                'grupo_id' => $grupo3A->id,
                'materia' => 'Ingeniería de Software',
                'profesor' => 'Laura Gabriela Torres',
                'dia_semana' => 'miercoles',
                'hora_inicio' => '07:00',
                'hora_fin' => '09:00',
                'aula' => 'Aula-301'
            ],
        ];

        // Insertar todos los horarios
        foreach ($horarios1A as $horario) {
            Horario::create($horario);
        }
        
        foreach ($horarios2A as $horario) {
            Horario::create($horario);
        }
        
        foreach ($horarios3A as $horario) {
            Horario::create($horario);
        }
    }
}
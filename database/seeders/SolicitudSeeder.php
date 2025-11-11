<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Solicitud;
use App\Models\Usuario;

class SolicitudSeeder extends Seeder
{
    public function run()
    {
        $admin = Usuario::where('rol', 'administrador')->first();

        // Solicitudes pendientes
        $solicitudesPendientes = [
            [
                'nombre_completo' => 'Pedro Alberto Ramírez',
                'email' => 'pedro.ramirez@email.com',
                'telefono' => '5551234567',
                'semestre' => 1,
                'especialidad' => 'Programación',
                'turno' => 'matutino',
                'estatus' => 'pendiente',
                'validado_por' => null,
            ],
            [
                'nombre_completo' => 'Lucía Fernanda Martínez',
                'email' => 'lucia.martinez@email.com',
                'telefono' => '5559876543',
                'semestre' => 1,
                'especialidad' => 'Contabilidad',
                'turno' => 'vespertino',
                'estatus' => 'pendiente',
                'validado_por' => null,
            ],
            [
                'nombre_completo' => 'Ricardo Andrés García',
                'email' => 'ricardo.garcia@email.com',
                'telefono' => '5554567890',
                'semestre' => 2,
                'especialidad' => 'Administración',
                'turno' => 'matutino',
                'estatus' => 'pendiente',
                'validado_por' => null,
            ],
        ];

        // Solicitudes aprobadas
        $solicitudesAprobadas = [
            [
                'nombre_completo' => 'Ana Cristina López',
                'email' => 'ana.lopez@email.com',
                'telefono' => '5552345678',
                'semestre' => 1,
                'especialidad' => 'Programación',
                'turno' => 'matutino',
                'estatus' => 'aprobada',
                'validado_por' => $admin->id,
            ],
            [
                'nombre_completo' => 'Miguel Ángel Torres',
                'email' => 'miguel.torres@email.com',
                'telefono' => '5558765432',
                'semestre' => 3,
                'especialidad' => 'Programación',
                'turno' => 'vespertino',
                'estatus' => 'aprobada',
                'validado_por' => $admin->id,
            ],
        ];

        // Solicitudes rechazadas
        $solicitudesRechazadas = [
            [
                'nombre_completo' => 'Carlos Eduardo Soto',
                'email' => 'carlos.soto@email.com',
                'telefono' => '5553456789',
                'semestre' => 1,
                'especialidad' => 'Programación',
                'turno' => 'matutino',
                'estatus' => 'rechazada',
                'validado_por' => $admin->id,
            ],
        ];

        foreach ($solicitudesPendientes as $solicitud) {
            Solicitud::create($solicitud);
        }

        foreach ($solicitudesAprobadas as $solicitud) {
            Solicitud::create($solicitud);
        }

        foreach ($solicitudesRechazadas as $solicitud) {
            Solicitud::create($solicitud);
        }
    }
}
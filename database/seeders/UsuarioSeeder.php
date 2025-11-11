<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        // Administrador principal
        Usuario::create([
            'nombre_completo' => 'Carlos Ramírez García',
            'email' => 'admin@escuela.com',
            'password' => Hash::make('password123'),
            'rol' => 'administrador',
            'estatus' => 'activo',
        ]);

        // Administrador secundario
        Usuario::create([
            'nombre_completo' => 'María Elena Sánchez',
            'email' => 'maria.admin@escuela.com',
            'password' => Hash::make('password123'),
            'rol' => 'administrador',
            'estatus' => 'activo',
        ]);

        // Profesores
        $profesores = [
            ['nombre' => 'Roberto López Fernández', 'email' => 'roberto.lopez@escuela.com'],
            ['nombre' => 'Ana Patricia Morales', 'email' => 'ana.morales@escuela.com'],
            ['nombre' => 'Jorge Alberto Ruiz', 'email' => 'jorge.ruiz@escuela.com'],
            ['nombre' => 'Laura Gabriela Torres', 'email' => 'laura.torres@escuela.com'],
            ['nombre' => 'Miguel Ángel Herrera', 'email' => 'miguel.herrera@escuela.com'],
            ['nombre' => 'Carmen Rosa Flores', 'email' => 'carmen.flores@escuela.com'],
            ['nombre' => 'Fernando Javier Mendoza', 'email' => 'fernando.mendoza@escuela.com'],
            ['nombre' => 'Patricia Isabel Castro', 'email' => 'patricia.castro@escuela.com'],
        ];

        foreach ($profesores as $profesor) {
            Usuario::create([
                'nombre_completo' => $profesor['nombre'],
                'email' => $profesor['email'],
                'password' => Hash::make('password123'),
                'rol' => 'profesor',
                'estatus' => 'activo',
            ]);
        }

        // Alumnos activos
        $alumnos = [
            'Juan Carlos Pérez Martínez',
            'María Fernanda González López',
            'Luis Eduardo Rodríguez Sánchez',
            'Andrea Valeria Hernández Cruz',
            'Diego Alejandro Ramírez Torres',
            'Sofía Isabella García Flores',
            'Daniel Antonio López Ruiz',
            'Valeria Alejandra Martínez Castro',
            'Carlos Eduardo Sánchez Morales',
            'Camila Sofía Torres Herrera',
            'Ángel Gabriel Flores Mendoza',
            'Regina Valentina Cruz López',
            'Emiliano José Morales García',
            'Isabella Nicole Ruiz Fernández',
            'Mateo Santiago Herrera Torres',
            'Renata Guadalupe Castro Sánchez',
            'Sebastián Alejandro Mendoza Cruz',
            'Daniela Fernanda López Morales',
            'Leonardo Miguel García Ruiz',
            'Valentina María Torres Castro',
        ];

        foreach ($alumnos as $index => $alumno) {
            Usuario::create([
                'nombre_completo' => $alumno,
                'email' => 'alumno' . ($index + 1) . '@escuela.com',
                'password' => Hash::make('password123'),
                'rol' => 'alumno',
                'estatus' => 'activo',
            ]);
        }

        // Alumnos pendientes
        for ($i = 1; $i <= 5; $i++) {
            Usuario::create([
                'nombre_completo' => 'Alumno Pendiente ' . $i,
                'email' => 'pendiente' . $i . '@escuela.com',
                'password' => Hash::make('password123'),
                'rol' => 'alumno',
                'estatus' => 'pendiente',
            ]);
        }
    }
}
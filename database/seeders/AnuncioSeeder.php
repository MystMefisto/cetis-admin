<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anuncio;
use App\Models\Usuario;
use Carbon\Carbon;

class AnuncioSeeder extends Seeder
{
    public function run()
    {
        $admin = Usuario::where('rol', 'administrador')->first();

        $anuncios = [
            [
                'titulo' => 'Inicio del Ciclo Escolar 2024-2025',
                'contenido' => 'Se informa a toda la comunidad estudiantil que el inicio del ciclo escolar 2024-2025 será el día 21 de agosto de 2024. Les recordamos llegar puntualmente con su uniforme completo.',
                'fecha_publicacion' => Carbon::now()->subDays(30),
                'activo' => true,
                'creado_por' => $admin->id,
            ],
            [
                'titulo' => 'Inscripciones Abiertas para Nuevos Alumnos',
                'contenido' => 'Las inscripciones para el próximo semestre estarán abiertas del 1 al 15 de enero. Los interesados pueden acudir a la oficina de control escolar de lunes a viernes de 8:00 AM a 3:00 PM.',
                'fecha_publicacion' => Carbon::now()->subDays(15),
                'activo' => true,
                'creado_por' => $admin->id,
            ],
            [
                'titulo' => 'Exámenes Parciales - Primera Evaluación',
                'contenido' => 'Los exámenes parciales de la primera evaluación se llevarán a cabo del 15 al 19 de octubre. Se solicita a los alumnos revisar sus horarios de exámenes en la página de control escolar.',
                'fecha_publicacion' => Carbon::now()->subDays(10),
                'activo' => true,
                'creado_por' => $admin->id,
            ],
            [
                'titulo' => 'Semana Cultural 2024',
                'contenido' => 'Del 4 al 8 de noviembre se realizará la Semana Cultural con diversas actividades artísticas, deportivas y académicas. ¡Todos están invitados a participar!',
                'fecha_publicacion' => Carbon::now()->subDays(5),
                'activo' => true,
                'creado_por' => $admin->id,
            ],
            [
                'titulo' => 'Taller de Programación Web Gratuito',
                'contenido' => 'Se abrirá un taller gratuito de Programación Web los sábados de 9:00 AM a 12:00 PM. Cupo limitado a 25 personas. Inscripciones en el laboratorio 101.',
                'fecha_publicacion' => Carbon::now()->subDays(3),
                'activo' => true,
                'creado_por' => $admin->id,
            ],
            [
                'titulo' => 'Suspensión de Clases por Festividades',
                'contenido' => 'Se informa que el día 20 de noviembre no habrá clases con motivo de la Revolución Mexicana. Las actividades se reanudarán el 21 de noviembre.',
                'fecha_publicacion' => Carbon::now()->subDays(1),
                'activo' => true,
                'creado_por' => $admin->id,
            ],
            [
                'titulo' => 'Mantenimiento del Sistema de Biblioteca',
                'contenido' => 'El sistema de biblioteca digital estará en mantenimiento el sábado 25 de noviembre de 8:00 AM a 2:00 PM. Disculpen las molestias.',
                'fecha_publicacion' => Carbon::now(),
                'activo' => true,
                'creado_por' => $admin->id,
            ],
            [
                'titulo' => 'Anuncio Antiguo - Inactivo',
                'contenido' => 'Este es un anuncio antiguo que ya no está activo.',
                'fecha_publicacion' => Carbon::now()->subMonths(6),
                'activo' => false,
                'creado_por' => $admin->id,
            ],
        ];

        foreach ($anuncios as $anuncio) {
            Anuncio::create($anuncio);
        }
    }
}
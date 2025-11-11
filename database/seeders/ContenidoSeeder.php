<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contenido;
use App\Models\Usuario;

class ContenidoSeeder extends Seeder
{
    public function run()
    {
        $admin = Usuario::where('rol', 'administrador')->first();

        $contenidos = [
            [
                'seccion' => 'mision',
                'contenido' => 'Formar profesionales técnicos competentes e innovadores en las áreas de Programación, Contabilidad y Administración, comprometidos con el desarrollo tecnológico y social de México, a través de una educación integral de calidad que promueva valores éticos y el aprendizaje continuo.',
                'actualizado_por' => $admin->id,
            ],
            [
                'seccion' => 'vision',
                'contenido' => 'Ser una institución educativa líder y reconocida a nivel nacional por la excelencia académica en la formación de técnicos profesionales, contribuyendo al desarrollo económico y social del país mediante la preparación de egresados altamente capacitados, innovadores y comprometidos con su comunidad.',
                'actualizado_por' => $admin->id,
            ],
            [
                'seccion' => 'contacto',
                'contenido' => "Dirección: Av. Educación Técnica #123, Col. Centro, Ciudad de México, CP 06000\n\nTeléfono: (55) 1234-5678\nEmail: contacto@escuela.com\n\nHorario de Atención:\nLunes a Viernes: 8:00 AM - 6:00 PM\nSábados: 9:00 AM - 2:00 PM\n\nSíguenos en redes sociales:\nFacebook: @EscuelaTecnica\nTwitter: @EscuelaTec\nInstagram: @escuela_tecnica",
                'actualizado_por' => $admin->id,
            ],
        ];

        foreach ($contenidos as $contenido) {
            Contenido::create($contenido);
        }
    }
}
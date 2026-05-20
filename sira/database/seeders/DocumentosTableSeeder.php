<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Documento;
use App\Models\Area;
use App\Models\User;
use App\Models\Expediente;

class DocumentosTableSeeder extends Seeder
{
    public function run()
    {
        $area = Area::where('sigla', 'SG')->first();
        $user = User::where('email', 'admin@sira.gob.pe')->first();
        $expediente = Expediente::first();

        $documentos = [
            [
                'codigo_unico' => 'DOC-2024001',
                'titulo' => 'Oficio Múltiple N° 001-2024',
                'descripcion' => 'Convocatoria a reunión de coordinación',
                'expediente_id' => $expediente->id,
                'area_id' => $area->id,
                'user_id' => $user->id,
                'tipo_documento' => 'OFICIO',
                'nivel_confidencialidad' => 'PUBLICO',
                'fecha_documento' => '2024-01-10',
                'soporte' => 'DIGITAL',
                'estado_fisico' => 'BUENO',
                'estado' => 'ACTIVO',
            ],
            [
                'codigo_unico' => 'DOC-2024002',
                'titulo' => 'Informe Técnico N° 005-2024',
                'descripcion' => 'Evaluación de proyectos',
                'expediente_id' => $expediente->id,
                'area_id' => $area->id,
                'user_id' => $user->id,
                'tipo_documento' => 'INFORME',
                'nivel_confidencialidad' => 'CONFIDENCIAL',
                'fecha_documento' => '2024-02-15',
                'soporte' => 'DIGITAL',
                'estado_fisico' => 'BUENO',
                'estado' => 'ACTIVO',
            ],
            [
                'codigo_unico' => 'DOC-2024003',
                'titulo' => 'Resolución de Alcaldía N° 089-2024',
                'descripcion' => 'Aprueba plan anual',
                'expediente_id' => $expediente->id,
                'area_id' => $area->id,
                'user_id' => $user->id,
                'tipo_documento' => 'RESOLUCION',
                'nivel_confidencialidad' => 'PUBLICO',
                'fecha_documento' => '2024-03-20',
                'soporte' => 'AMBOS',
                'estado_fisico' => 'BUENO',
                'ubicacion_fisica' => 'Archivo Central - Caja 1',
                'numero_folios' => 15,
                'estado' => 'ACTIVO',
            ],
        ];

        foreach ($documentos as $documento) {
            Documento::create($documento);
        }
    }
}
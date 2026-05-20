<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Expediente;
use App\Models\Area;
use App\Models\User;

class ExpedientesTableSeeder extends Seeder
{
    public function run()
    {
        $area = Area::where('sigla', 'SG')->first();
        $user = User::where('email', 'admin@sira.gob.pe')->first();

        $expedientes = [
            [
                'codigo_expediente' => 'EXP-2024-001',
                'nombre' => 'Proyecto de Mejoramiento de Parques',
                'descripcion' => 'Expediente para el mejoramiento de áreas verdes',
                'area_id' => $area->id,
                'responsable_user_id' => $user->id,
                'tipo_expediente' => 'ADMINISTRATIVO',
                'estado' => 'ABIERTO',
                'fecha_apertura' => '2024-01-15',
                'nivel_confidencialidad' => 'PUBLICO',
            ],
            [
                'codigo_expediente' => 'EXP-2024-002',
                'nombre' => 'Contratación de Servicios de Limpieza',
                'descripcion' => 'Contratación anual de limpieza municipal',
                'area_id' => $area->id,
                'responsable_user_id' => $user->id,
                'tipo_expediente' => 'LEGAL',
                'estado' => 'EN_TRAMITE',
                'fecha_apertura' => '2024-02-10',
                'nivel_confidencialidad' => 'RESERVADO',
            ],
            [
                'codigo_expediente' => 'EXP-2024-003',
                'nombre' => 'Adquisición de Equipos de Cómputo',
                'descripcion' => 'Compra de 50 computadoras',
                'area_id' => $area->id,
                'responsable_user_id' => $user->id,
                'tipo_expediente' => 'FINANCIERO',
                'estado' => 'CERRADO',
                'fecha_apertura' => '2024-01-05',
                'fecha_cierre' => '2024-03-20',
                'nivel_confidencialidad' => 'CONFIDENCIAL',
            ],
        ];

        foreach ($expedientes as $expediente) {
            Expediente::create($expediente);
        }
    }
}
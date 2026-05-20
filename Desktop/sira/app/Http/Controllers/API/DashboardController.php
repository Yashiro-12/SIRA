<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Documento;
use App\Models\Expediente;
use App\Models\EntregaDocumento;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $totalDocumentos = Documento::count();
        $totalExpedientes = Expediente::count();
        $totalAreas = Area::count();
        $totalUsuarios = User::count();
        $prestamosActivos = EntregaDocumento::where('estado', 'PRESTADO')->count();

        // Documentos del mes actual
        $documentosMes = Documento::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Variación respecto al mes anterior
        $documentosMesAnterior = Documento::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        
        $variacion = $documentosMesAnterior > 0 
            ? round(($documentosMes - $documentosMesAnterior) / $documentosMesAnterior * 100, 1)
            : 0;

        $documentosPorTipo = Documento::selectRaw('tipo_documento, count(*) as total')
            ->groupBy('tipo_documento')
            ->get();

        $documentosPorArea = Documento::selectRaw('areas.nombre, count(documentos.id) as total')
            ->join('areas', 'documentos.area_id', '=', 'areas.id')
            ->groupBy('areas.nombre')
            ->get();

        $documentosPorMes = Documento::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as mes, count(*) as total')
            ->groupBy('mes')
            ->orderBy('mes', 'desc')
            ->limit(12)
            ->get()
            ->reverse()
            ->values();

        $documentosRecientes = Documento::with('area')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get(['id', 'titulo', 'codigo_unico', 'fecha_documento', 'area_id', 'visualizaciones', 'descargas']);

        return response()->json([
            'total_documentos' => $totalDocumentos,
            'total_expedientes' => $totalExpedientes,
            'total_areas' => $totalAreas,
            'total_usuarios' => $totalUsuarios,
            'prestamos_activos' => $prestamosActivos,
            'documentos_mes' => $documentosMes,
            'variacion_documentos' => $variacion,
            'documentos_por_tipo' => $documentosPorTipo,
            'documentos_por_mes' => $documentosPorMes,
            'documentos_por_area' => $documentosPorArea,
            'documentos_recientes' => $documentosRecientes,
        ]);
    }
}
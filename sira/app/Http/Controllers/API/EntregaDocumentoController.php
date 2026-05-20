<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\EntregaDocumento;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EntregaDocumentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $entregas = EntregaDocumento::with('documento', 'entregadoPor', 'recibidoPor', 'areaDestino')
            ->paginate(15);
        return response()->json($entregas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'documento_id' => 'required|exists:documentos,id',
            'recibido_por' => 'required|exists:users,id',
            'area_destino_id' => 'required|exists:areas,id',
            'fecha_entrega' => 'required|date',
        ]);

        $codigo_entrega = 'ENT-' . date('Ymd') . '-' . Str::random(6);

        $entrega = EntregaDocumento::create([
            'codigo_entrega' => $codigo_entrega,
            'documento_id' => $request->documento_id,
            'entregado_por' => auth()->id(),
            'recibido_por' => $request->recibido_por,
            'area_destino_id' => $request->area_destino_id,
            'fecha_entrega' => $request->fecha_entrega,
            'estado' => 'PRESTADO',
            'observaciones' => $request->observaciones,
        ]);

        return response()->json($entrega, 201);
    }

    public function devolver($id)
    {
        $entrega = EntregaDocumento::findOrFail($id);
        $entrega->update([
            'fecha_recepcion' => now(),
            'estado' => 'DEVUELTO',
        ]);

        return response()->json($entrega);
    }

    public function prestamosActivos()
    {
        $entregas = EntregaDocumento::where('estado', 'PRESTADO')
            ->with('documento', 'recibidoPor')
            ->get();
        return response()->json($entregas);
    }
}
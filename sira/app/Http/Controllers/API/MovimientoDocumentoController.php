<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\MovimientoDocumento;
use Illuminate\Http\Request;

class MovimientoDocumentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index($documento_id)
    {
        $documento = Documento::findOrFail($documento_id);
        $movimientos = $documento->movimientos()->with('origenArea', 'destinoArea', 'user')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($movimientos);
    }

    public function store(Request $request, $documento_id)
    {
        $documento = Documento::findOrFail($documento_id);

        $request->validate([
            'tipo_movimiento' => 'required|in:DERIVACION,DEVOLUCION,ARCHIVO,REASIGNACION',
            'destino_area_id' => 'required|exists:areas,id',
            'comentario' => 'nullable|string',
        ]);

        $movimiento = MovimientoDocumento::create([
            'documento_id' => $documento_id,
            'tipo_movimiento' => $request->tipo_movimiento,
            'origen_area_id' => $documento->area_id,
            'destino_area_id' => $request->destino_area_id,
            'user_id' => auth()->id(),
            'comentario' => $request->comentario,
        ]);

        // Actualizar el área del documento
        $documento->update(['area_id' => $request->destino_area_id]);

        return response()->json($movimiento, 201);
    }
}
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $expedientes = Expediente::with('area', 'responsable')->paginate(15);
        return response()->json($expedientes);
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo_expediente' => 'required|string|max:50|unique:expedientes',
            'nombre' => 'required|string|max:255',
            'area_id' => 'required|exists:areas,id',
            'tipo_expediente' => 'required|in:ADMINISTRATIVO,LEGAL,TECNICO,FINANCIERO,OTRO',
            'fecha_apertura' => 'required|date',
        ]);

        $expediente = Expediente::create($request->all());
        return response()->json($expediente, 201);
    }

    public function show($id)
    {
        $expediente = Expediente::with('area', 'responsable', 'documentos', 'movimientos')->findOrFail($id);
        return response()->json($expediente);
    }

    public function update(Request $request, $id)
    {
        $expediente = Expediente::findOrFail($id);

        $request->validate([
            'codigo_expediente' => 'string|max:50|unique:expedientes,codigo_expediente,' . $id,
            'nombre' => 'string|max:255',
            'area_id' => 'exists:areas,id',
            'tipo_expediente' => 'in:ADMINISTRATIVO,LEGAL,TECNICO,FINANCIERO,OTRO',
            'estado' => 'in:ABIERTO,EN_TRAMITE,CERRADO,ARCHIVADO,ANULADO',
            'fecha_apertura' => 'date',
            'fecha_cierre' => 'nullable|date',
        ]);

        $expediente->update($request->all());
        return response()->json($expediente);
    }

    public function destroy($id)
    {
        $expediente = Expediente::findOrFail($id);
        $expediente->delete();
        return response()->json(null, 204);
    }

    public function buscarPorCodigo($codigo)
    {
        $expediente = Expediente::where('codigo_expediente', 'LIKE', "%{$codigo}%")->get();
        return response()->json($expediente);
    }

    public function documentos($id)
    {
        $expediente = Expediente::findOrFail($id);
        $documentos = $expediente->documentos()->paginate(15);
        return response()->json($documentos);
    }
}
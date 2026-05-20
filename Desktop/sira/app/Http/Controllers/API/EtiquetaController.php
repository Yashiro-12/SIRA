<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Etiqueta;
use Illuminate\Http\Request;

class EtiquetaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $etiquetas = Etiqueta::withCount('documentos')->paginate(15);
        return response()->json($etiquetas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:etiquetas',
        ]);

        $etiqueta = Etiqueta::create($request->all());
        return response()->json($etiqueta, 201);
    }

    public function show($id)
    {
        $etiqueta = Etiqueta::with('documentos')->findOrFail($id);
        return response()->json($etiqueta);
    }

    public function update(Request $request, $id)
    {
        $etiqueta = Etiqueta::findOrFail($id);

        $request->validate([
            'nombre' => 'string|max:100|unique:etiquetas,nombre,' . $id,
        ]);

        $etiqueta->update($request->all());
        return response()->json($etiqueta);
    }

    public function destroy($id)
    {
        $etiqueta = Etiqueta::findOrFail($id);
        $etiqueta->delete();
        return response()->json(null, 204);
    }

    public function listadoTodos()
    {
        $etiquetas = Etiqueta::all(['id', 'nombre']);
        return response()->json($etiquetas);
    }
}
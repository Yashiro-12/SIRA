<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $areas = Area::paginate(15);
        return response()->json($areas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'sigla' => 'required|string|max:20|unique:areas',
            'correo' => 'nullable|email|max:100',
        ]);

        $area = Area::create($request->all());
        return response()->json($area, 201);
    }

    public function show($id)
    {
        $area = Area::with('users', 'documentos')->findOrFail($id);
        return response()->json($area);
    }

    public function update(Request $request, $id)
    {
        $area = Area::findOrFail($id);

        $request->validate([
            'nombre' => 'string|max:100',
            'sigla' => 'string|max:20|unique:areas,sigla,' . $id,
            'correo' => 'nullable|email|max:100',
        ]);

        $area->update($request->all());
        return response()->json($area);
    }

    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        $area->delete();
        return response()->json(null, 204);
    }

    public function listadoActivos()
    {
        $areas = Area::where('activo', true)->get(['id', 'nombre', 'sigla']);
        return response()->json($areas);
    }
}
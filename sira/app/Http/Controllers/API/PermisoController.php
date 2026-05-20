<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Permiso;
use Illuminate\Http\Request;

class PermisoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $permisos = Permiso::paginate(15);
        return response()->json($permisos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:permisos',
        ]);

        $permiso = Permiso::create($request->all());
        return response()->json($permiso, 201);
    }

    public function show($id)
    {
        $permiso = Permiso::with('roles')->findOrFail($id);
        return response()->json($permiso);
    }

    public function update(Request $request, $id)
    {
        $permiso = Permiso::findOrFail($id);

        $request->validate([
            'nombre' => 'string|max:100|unique:permisos,nombre,' . $id,
        ]);

        $permiso->update($request->all());
        return response()->json($permiso);
    }

    public function destroy($id)
    {
        $permiso = Permiso::findOrFail($id);
        $permiso->delete();
        return response()->json(null, 204);
    }

    public function listadoTodos()
    {
        $permisos = Permiso::all(['id', 'nombre']);
        return response()->json($permisos);
    }
}
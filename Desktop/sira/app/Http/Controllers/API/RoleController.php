<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $roles = Role::with('permisos')->paginate(15);
        return response()->json($roles);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:roles',
        ]);

        $role = Role::create($request->all());

        if ($request->has('permisos')) {
            $role->permisos()->sync($request->permisos);
        }

        return response()->json($role->load('permisos'), 201);
    }

    public function show($id)
    {
        $role = Role::with('permisos', 'users')->findOrFail($id);
        return response()->json($role);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'nombre' => 'string|max:50|unique:roles,nombre,' . $id,
        ]);

        $role->update($request->all());

        if ($request->has('permisos')) {
            $role->permisos()->sync($request->permisos);
        }

        return response()->json($role->load('permisos'));
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return response()->json(null, 204);
    }
}
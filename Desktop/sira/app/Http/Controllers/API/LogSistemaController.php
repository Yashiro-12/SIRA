<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\LogSistema;
use Illuminate\Http\Request;

class LogSistemaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $logs = LogSistema::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(30);
        return response()->json($logs);
    }

    public function show($id)
    {
        $log = LogSistema::with('user')->findOrFail($id);
        return response()->json($log);
    }

    public function porTabla($tabla, $registro_id)
    {
        $logs = LogSistema::where('tabla', $tabla)
            ->where('registro_id', $registro_id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($logs);
    }

    public function porUsuario($user_id)
    {
        $logs = LogSistema::where('user_id', $user_id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(30);
        return response()->json($logs);
    }
}
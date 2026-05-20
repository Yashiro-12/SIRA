<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\DocumentoArchivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentoArchivoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index($documento_id)
    {
        $documento = Documento::findOrFail($documento_id);
        $versiones = $documento->archivos()->orderBy('version_numero', 'desc')->get();
        return response()->json($versiones);
    }

    public function store(Request $request, $documento_id)
    {
        $documento = Documento::findOrFail($documento_id);

        $request->validate([
            'archivo' => 'required|file|mimes:pdf|max:10240',
            'comentario' => 'nullable|string',
        ]);

        // Obtener última versión
        $ultimaVersion = $documento->archivos()->max('version_numero') ?? 0;
        $nuevaVersion = $ultimaVersion + 1;

        // Marcar versiones anteriores como no actuales
        $documento->archivos()->update(['es_version_actual' => false]);

        // Subir nuevo archivo
        $archivo = $request->file('archivo');
        $ruta = $archivo->store('documentos', 'public');

        $nuevoArchivo = DocumentoArchivo::create([
            'documento_id' => $documento_id,
            'version_numero' => $nuevaVersion,
            'archivo_ruta' => $ruta,
            'archivo_nombre_original' => $archivo->getClientOriginalName(),
            'mime_type' => $archivo->getMimeType(),
            'tamano_kb' => round($archivo->getSize() / 1024),
            'es_version_actual' => true,
            'comentario' => $request->comentario,
            'user_id' => auth()->id(),
        ]);

        return response()->json($nuevoArchivo, 201);
    }

    public function download($documento_id, $version_id = null)
    {
        $documento = Documento::findOrFail($documento_id);
        
        if ($version_id) {
            $archivo = $documento->archivos()->findOrFail($version_id);
        } else {
            $archivo = $documento->archivos()->where('es_version_actual', true)->firstOrFail();
        }

        // Incrementar contador de descargas del documento
        $documento->increment('descargas');

        return Storage::disk('public')->download($archivo->archivo_ruta, $archivo->archivo_nombre_original);
    }
}
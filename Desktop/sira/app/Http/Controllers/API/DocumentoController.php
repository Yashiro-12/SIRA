<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\DocumentoArchivo;
use App\Models\LogSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

   public function index(Request $request)
{
    $query = Documento::query()->with(['area', 'user', 'etiquetas']);
    
    // Filtros
    if ($request->filled('titulo')) {
        $query->where('titulo', 'LIKE', '%' . $request->titulo . '%');
    }
    
    if ($request->filled('tipo_documento')) {
        $query->where('tipo_documento', $request->tipo_documento);
    }
    
    if ($request->filled('fecha_desde')) {
        $query->whereDate('fecha_documento', '>=', $request->fecha_desde);
    }
    
    if ($request->filled('fecha_hasta')) {
        $query->whereDate('fecha_documento', '<=', $request->fecha_hasta);
    }
    
    $documentos = $query->latest()->paginate(15);
    
    return response()->json($documentos);
}

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'tipo_documento' => 'required|in:OFICIO,MEMORANDUM,INFORME,RESOLUCION,DIRECTIVA,CERTIFICACION,OTRO',
            'fecha_documento' => 'required|date',
            'soporte' => 'required|in:DIGITAL,FISICO,AMBOS',
            'archivo' => 'required_if:soporte,DIGITAL,AMBOS|file|mimes:pdf|max:10240',
            'area_id' => 'required|exists:areas,id',
        ]);

        // Generar código único
        $codigo_unico = 'DOC-' . date('Ymd') . '-' . Str::random(6);

        $documento = Documento::create([
            'codigo_unico' => $codigo_unico,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'expediente_id' => $request->expediente_id,
            'area_id' => $request->area_id,
            'user_id' => auth()->id(),
            'tipo_documento' => $request->tipo_documento,
            'nivel_confidencialidad' => $request->nivel_confidencialidad ?? 'PUBLICO',
            'fecha_documento' => $request->fecha_documento,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'ubicacion_fisica' => $request->ubicacion_fisica,
            'numero_folios' => $request->numero_folios,
            'soporte' => $request->soporte,
            'estado_fisico' => $request->estado_fisico,
            'estado' => 'ACTIVO',
        ]);

        // Subir archivo si es digital
        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo');
            $ruta = $archivo->store('documentos', 'public');
            
            DocumentoArchivo::create([
                'documento_id' => $documento->id,
                'version_numero' => 1,
                'archivo_ruta' => $ruta,
                'archivo_nombre_original' => $archivo->getClientOriginalName(),
                'mime_type' => $archivo->getMimeType(),
                'tamano_kb' => round($archivo->getSize() / 1024),
                'es_version_actual' => true,
                'user_id' => auth()->id(),
            ]);
        }

        // Asignar etiquetas
        if ($request->has('etiquetas')) {
            $documento->etiquetas()->sync($request->etiquetas);
        }

        // Registrar log
        LogSistema::create([
            'user_id' => auth()->id(),
            'accion' => 'CREAR',
            'tabla' => 'documentos',
            'registro_id' => $documento->id,
            'datos_nuevos' => json_encode($documento),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json($documento->load('area', 'user', 'etiquetas'), 201);
    }

    public function show($id)
    {
        $documento = Documento::with('area', 'user', 'expediente', 'etiquetas', 'archivos')->findOrFail($id);
        
        // Incrementar visualizaciones
        $documento->increment('visualizaciones');
        
        return response()->json($documento);
    }

    public function update(Request $request, $id)
    {
        $documento = Documento::findOrFail($id);

        $request->validate([
            'titulo' => 'string|max:200',
            'tipo_documento' => 'in:OFICIO,MEMORANDUM,INFORME,RESOLUCION,DIRECTIVA,CERTIFICACION,OTRO',
            'fecha_documento' => 'date',
            'soporte' => 'in:DIGITAL,FISICO,AMBOS',
            'estado' => 'in:ACTIVO,ARCHIVADO,ELIMINADO',
        ]);

        $datos_viejos = $documento->toJson();
        $documento->update($request->all());

        // Registrar log
        LogSistema::create([
            'user_id' => auth()->id(),
            'accion' => 'EDITAR',
            'tabla' => 'documentos',
            'registro_id' => $documento->id,
            'datos_viejos' => $datos_viejos,
            'datos_nuevos' => json_encode($documento),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json($documento);
    }

    public function destroy($id)
    {
        $documento = Documento::findOrFail($id);
        
        // Eliminar archivos físicos
        foreach ($documento->archivos as $archivo) {
            Storage::disk('public')->delete($archivo->archivo_ruta);
        }
        
        $documento->delete();
        
        return response()->json(null, 204);
    }

    public function buscar(Request $request)
    {
        $query = Documento::query();

        if ($request->has('titulo')) {
            $query->where('titulo', 'LIKE', "%{$request->titulo}%");
        }

        if ($request->has('tipo_documento')) {
            $query->where('tipo_documento', $request->tipo_documento);
        }

        if ($request->has('area_id')) {
            $query->where('area_id', $request->area_id);
        }

        if ($request->has('fecha_desde')) {
            $query->whereDate('fecha_documento', '>=', $request->fecha_desde);
        }

        if ($request->has('fecha_hasta')) {
            $query->whereDate('fecha_documento', '<=', $request->fecha_hasta);
        }

        $documentos = $query->with('area', 'user')->paginate(15);
        return response()->json($documentos);
    }

    public function misDocumentos()
    {
        $documentos = Documento::where('user_id', auth()->id())->paginate(15);
        return response()->json($documentos);
    }
}
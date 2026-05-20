<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use SoftDeletes;

    protected $table = 'documentos';

    protected $fillable = [
        'codigo_unico',
        'titulo',
        'descripcion',
        'expediente_id',
        'area_id',
        'user_id',
        'tipo_documento',
        'nivel_confidencialidad',
        'fecha_documento',
        'fecha_vencimiento',
        'ubicacion_fisica',
        'numero_folios',
        'soporte',
        'estado_fisico',
        'visualizaciones',
        'descargas',
        'estado'
    ];

    protected $casts = [
        'fecha_documento' => 'date',
        'fecha_vencimiento' => 'date',
        'visualizaciones' => 'integer',
        'descargas' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relaciones
    public function expediente()
    {
        return $this->belongsTo(Expediente::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function archivos()
    {
        return $this->hasMany(DocumentoArchivo::class);
    }

    public function etiquetas()
    {
        return $this->belongsToMany(Etiqueta::class, 'documento_etiquetas');
    }

    public function permisosEspeciales()
    {
        return $this->hasMany(DocumentoPermiso::class);
    }

    public function entregas()
    {
        return $this->hasMany(EntregaDocumento::class);
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoDocumento::class);
    }

    // Método para incrementar visualizaciones
    public function incrementarVisualizaciones()
    {
        $this->increment('visualizaciones');
    }

    // Método para incrementar descargas
    public function incrementarDescargas()
    {
        $this->increment('descargas');
    }

    // Obtener el archivo actual (última versión)
    public function archivoActual()
    {
        return $this->archivos()->where('es_version_actual', true)->first();
    }
}
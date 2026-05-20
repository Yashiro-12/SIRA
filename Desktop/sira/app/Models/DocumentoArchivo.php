<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoArchivo extends Model
{
    protected $table = 'documento_archivos';

    protected $fillable = [
        'documento_id',
        'version_numero',
        'archivo_ruta',
        'archivo_nombre_original',
        'mime_type',
        'tamano_kb',
        'checksum',
        'es_version_actual',
        'comentario',
        'user_id'
    ];

    protected $casts = [
        'version_numero' => 'integer',
        'tamano_kb' => 'integer',
        'es_version_actual' => 'boolean',
        'created_at' => 'datetime'
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
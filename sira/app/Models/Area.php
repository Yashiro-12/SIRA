<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use SoftDeletes;

    protected $table = 'areas';

    protected $fillable = [
        'nombre',
        'sigla',
        'descripcion',
        'responsable',
        'codigo',
        'ubicacion',
        'correo',
        'telefono',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relaciones
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function expedientes()
    {
        return $this->hasMany(Expediente::class);
    }

    public function documentosEntregas()
    {
        return $this->hasMany(EntregaDocumento::class, 'area_destino_id');
    }

    public function expedientesEntregas()
    {
        return $this->hasMany(EntregaExpediente::class, 'area_destino_id');
    }
}
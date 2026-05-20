<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expediente extends Model
{
    use SoftDeletes;

    protected $table = 'expedientes';

    protected $fillable = [
        'codigo_expediente',
        'nombre',
        'descripcion',
        'area_id',
        'responsable_user_id',
        'tipo_expediente',
        'estado',
        'fecha_apertura',
        'fecha_cierre',
        'nivel_confidencialidad',
        'ubicacion_fisica',
        'numero_caja',
        'numero_tomo',
        'observaciones'
    ];

    protected $casts = [
        'fecha_apertura' => 'date',
        'fecha_cierre' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relaciones
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_user_id');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function entregas()
    {
        return $this->hasMany(EntregaExpediente::class);
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoExpediente::class);
    }
}
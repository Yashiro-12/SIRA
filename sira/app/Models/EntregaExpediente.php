<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntregaExpediente extends Model
{
    protected $table = 'entregas_expedientes';

    protected $fillable = [
        'codigo_entrega',
        'expediente_id',
        'entregado_por',
        'recibido_por',
        'area_destino_id',
        'fecha_entrega',
        'fecha_recepcion',
        'estado',
        'observaciones',
        'constancia_pdf'
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
        'fecha_recepcion' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function expediente()
    {
        return $this->belongsTo(Expediente::class);
    }

    public function entregadoPor()
    {
        return $this->belongsTo(User::class, 'entregado_por');
    }

    public function recibidoPor()
    {
        return $this->belongsTo(User::class, 'recibido_por');
    }

    public function areaDestino()
    {
        return $this->belongsTo(Area::class, 'area_destino_id');
    }
}
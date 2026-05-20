<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntregaDocumento extends Model
{
    protected $table = 'entregas_documentos';

    protected $fillable = [
        'codigo_entrega',
        'documento_id',
        'entregado_por',
        'recibido_por',
        'area_destino_id',
        'fecha_entrega',
        'fecha_recepcion',
        'estado',
        'observaciones',
        'constancia_pdf',
        'hash_verificacion'
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
        'fecha_recepcion' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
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
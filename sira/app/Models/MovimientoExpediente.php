<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoExpediente extends Model
{
    protected $table = 'movimientos_expedientes';

    protected $fillable = [
        'expediente_id',
        'tipo_movimiento',
        'origen_area_id',
        'destino_area_id',
        'user_id',
        'comentario'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function expediente()
    {
        return $this->belongsTo(Expediente::class);
    }

    public function origenArea()
    {
        return $this->belongsTo(Area::class, 'origen_area_id');
    }

    public function destinoArea()
    {
        return $this->belongsTo(Area::class, 'destino_area_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
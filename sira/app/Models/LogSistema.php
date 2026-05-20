<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogSistema extends Model
{
    protected $table = 'logs_sistema';

    protected $fillable = [
        'user_id',
        'accion',
        'tabla',
        'registro_id',
        'datos_viejos',
        'datos_nuevos',
        'ip',
        'user_agent'
    ];

    protected $casts = [
        'datos_viejos' => 'array',
        'datos_nuevos' => 'array',
        'created_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
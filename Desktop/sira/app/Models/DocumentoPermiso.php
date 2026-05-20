<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoPermiso extends Model
{
    protected $table = 'documento_permisos';

    protected $fillable = [
        'documento_id',
        'user_id',
        'area_id',
        'permiso'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
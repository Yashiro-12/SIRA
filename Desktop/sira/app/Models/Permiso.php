<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    protected $table = 'permisos';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    // Relaciones
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}
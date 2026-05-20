<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    // Relaciones
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'role_permissions');
    }
}
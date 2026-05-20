<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'area_id',
        'activo'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relaciones
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function documentoArchivos()
    {
        return $this->hasMany(DocumentoArchivo::class);
    }

    public function entregasRealizadas()
    {
        return $this->hasMany(EntregaDocumento::class, 'entregado_por');
    }

    public function entregasRecibidas()
    {
        return $this->hasMany(EntregaDocumento::class, 'recibido_por');
    }

    public function logs()
    {
        return $this->hasMany(LogSistema::class);
    }

    // Método para verificar si tiene un rol
    public function tieneRol($rolNombre)
    {
        return $this->roles()->where('nombre', $rolNombre)->exists();
    }

    // Método para verificar si tiene un permiso
    public function tienePermiso($permisoNombre)
    {
        foreach ($this->roles as $role) {
            if ($role->permisos()->where('nombre', $permisoNombre)->exists()) {
                return true;
            }
        }
        return false;
    }
}
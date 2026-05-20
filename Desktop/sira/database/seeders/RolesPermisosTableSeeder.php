<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permiso;
use Illuminate\Support\Facades\DB;

class RolesPermisosTableSeeder extends Seeder
{
    public function run()
    {
        // =========================================
        // CREAR ROLES
        // =========================================
        $roles = [
            ['nombre' => 'ADMIN', 'descripcion' => 'Administrador del sistema - Acceso total'],
            ['nombre' => 'ARCHIVERO', 'descripcion' => 'Archivero - Puede subir, editar, eliminar documentos'],
            ['nombre' => 'CONSULTOR', 'descripcion' => 'Consultor - Solo puede ver y descargar documentos'],
            ['nombre' => 'JEFE_AREA', 'descripcion' => 'Jefe de área - Puede gestionar documentos de su área'],
            ['nombre' => 'ASISTENTE', 'descripcion' => 'Asistente - Permisos limitados'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        // =========================================
        // CREAR PERMISOS
        // =========================================
        $permisos = [
            // Documentos
            ['nombre' => 'documentos.crear', 'descripcion' => 'Puede crear documentos'],
            ['nombre' => 'documentos.editar', 'descripcion' => 'Puede editar documentos'],
            ['nombre' => 'documentos.eliminar', 'descripcion' => 'Puede eliminar documentos'],
            ['nombre' => 'documentos.ver', 'descripcion' => 'Puede ver documentos'],
            ['nombre' => 'documentos.descargar', 'descripcion' => 'Puede descargar documentos'],
            ['nombre' => 'documentos.versionar', 'descripcion' => 'Puede versionar documentos'],
            
            // Expedientes
            ['nombre' => 'expedientes.crear', 'descripcion' => 'Puede crear expedientes'],
            ['nombre' => 'expedientes.editar', 'descripcion' => 'Puede editar expedientes'],
            ['nombre' => 'expedientes.eliminar', 'descripcion' => 'Puede eliminar expedientes'],
            ['nombre' => 'expedientes.ver', 'descripcion' => 'Puede ver expedientes'],
            
            // Áreas
            ['nombre' => 'areas.crear', 'descripcion' => 'Puede crear áreas'],
            ['nombre' => 'areas.editar', 'descripcion' => 'Puede editar áreas'],
            ['nombre' => 'areas.eliminar', 'descripcion' => 'Puede eliminar áreas'],
            ['nombre' => 'areas.ver', 'descripcion' => 'Puede ver áreas'],
            
            // Usuarios
            ['nombre' => 'usuarios.crear', 'descripcion' => 'Puede crear usuarios'],
            ['nombre' => 'usuarios.editar', 'descripcion' => 'Puede editar usuarios'],
            ['nombre' => 'usuarios.eliminar', 'descripcion' => 'Puede eliminar usuarios'],
            ['nombre' => 'usuarios.ver', 'descripcion' => 'Puede ver usuarios'],
            
            // Roles y Permisos
            ['nombre' => 'roles.asignar', 'descripcion' => 'Puede asignar roles'],
            ['nombre' => 'permisos.asignar', 'descripcion' => 'Puede asignar permisos'],
            
            // Préstamos
            ['nombre' => 'prestamos.crear', 'descripcion' => 'Puede crear préstamos'],
            ['nombre' => 'prestamos.devolver', 'descripcion' => 'Puede devolver préstamos'],
            
            // Logs
            ['nombre' => 'logs.ver', 'descripcion' => 'Puede ver logs del sistema'],
            
            // Dashboard
            ['nombre' => 'dashboard.ver', 'descripcion' => 'Puede ver el dashboard'],
        ];

        foreach ($permisos as $permiso) {
            Permiso::create($permiso);
        }

        // =========================================
        // ASIGNAR PERMISOS A ROLES
        // =========================================
        
        // ADMIN: Todos los permisos
        $admin = Role::where('nombre', 'ADMIN')->first();
        $todosPermisos = Permiso::all();
        $admin->permisos()->sync($todosPermisos->pluck('id')->toArray());

        // ARCHIVERO: Permisos de documentos y expedientes (sin eliminar)
        $archivero = Role::where('nombre', 'ARCHIVERO')->first();
        $permisosArchivero = Permiso::whereIn('nombre', [
            'documentos.crear', 'documentos.editar', 'documentos.ver', 'documentos.descargar', 'documentos.versionar',
            'expedientes.crear', 'expedientes.editar', 'expedientes.ver',
            'prestamos.crear', 'prestamos.devolver',
            'dashboard.ver'
        ])->get();
        $archivero->permisos()->sync($permisosArchivero->pluck('id')->toArray());

        // JEFE_AREA: Permisos de su área
        $jefeArea = Role::where('nombre', 'JEFE_AREA')->first();
        $permisosJefe = Permiso::whereIn('nombre', [
            'documentos.crear', 'documentos.editar', 'documentos.ver', 'documentos.descargar',
            'expedientes.ver', 'expedientes.crear',
            'dashboard.ver'
        ])->get();
        $jefeArea->permisos()->sync($permisosJefe->pluck('id')->toArray());

        // CONSULTOR: Solo ver y descargar
        $consultor = Role::where('nombre', 'CONSULTOR')->first();
        $permisosConsultor = Permiso::whereIn('nombre', [
            'documentos.ver', 'documentos.descargar',
            'expedientes.ver',
            'dashboard.ver'
        ])->get();
        $consultor->permisos()->sync($permisosConsultor->pluck('id')->toArray());

        // ASISTENTE: Permisos básicos
        $asistente = Role::where('nombre', 'ASISTENTE')->first();
        $permisosAsistente = Permiso::whereIn('nombre', [
            'documentos.crear', 'documentos.ver', 'documentos.descargar',
            'expedientes.ver',
        ])->get();
        $asistente->permisos()->sync($permisosAsistente->pluck('id')->toArray());
    }
}
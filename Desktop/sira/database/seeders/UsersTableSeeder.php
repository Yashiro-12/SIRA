<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Area;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Obtener áreas
        $sg = Area::where('sigla', 'SG')->first();
        $gm = Area::where('sigla', 'GM')->first();
        $rrhh = Area::where('sigla', 'RRHH')->first();

        // Obtener roles
        $rolAdmin = Role::where('nombre', 'ADMIN')->first();
        $rolArchivero = Role::where('nombre', 'ARCHIVERO')->first();
        $rolJefeArea = Role::where('nombre', 'JEFE_AREA')->first();
        $rolConsultor = Role::where('nombre', 'CONSULTOR')->first();

        // Usuario ADMIN
        $admin = User::create([
            'name' => 'Administrador SIRA',
            'email' => 'admin@sira.gob.pe',
            'password' => Hash::make('12345678'),
            'area_id' => $gm->id,
            'activo' => true,
            'email_verified_at' => now(),
        ]);
        $admin->roles()->sync([$rolAdmin->id]);

        // Usuario ARCHIVERO
        $archivero = User::create([
            'name' => 'Archivero Principal',
            'email' => 'archivero@sira.gob.pe',
            'password' => Hash::make('12345678'),
            'area_id' => $sg->id,
            'activo' => true,
            'email_verified_at' => now(),
        ]);
        $archivero->roles()->sync([$rolArchivero->id]);

        // Usuario JEFE DE ÁREA
        $jefe = User::create([
            'name' => 'Jefe RRHH',
            'email' => 'jefe.rrhh@sira.gob.pe',
            'password' => Hash::make('12345678'),
            'area_id' => $rrhh->id,
            'activo' => true,
            'email_verified_at' => now(),
        ]);
        $jefe->roles()->sync([$rolJefeArea->id]);

        // Usuario CONSULTOR
        $consultor = User::create([
            'name' => 'Consultor Externo',
            'email' => 'consultor@sira.gob.pe',
            'password' => Hash::make('12345678'),
            'area_id' => $sg->id,
            'activo' => true,
            'email_verified_at' => now(),
        ]);
        $consultor->roles()->sync([$rolConsultor->id]);

        // Usuario normal
        $usuario = User::create([
            'name' => 'Usuario Normal',
            'email' => 'usuario@sira.gob.pe',
            'password' => Hash::make('12345678'),
            'area_id' => $sg->id,
            'activo' => true,
            'email_verified_at' => now(),
        ]);
        $usuario->roles()->sync([$rolConsultor->id]);
    }
}
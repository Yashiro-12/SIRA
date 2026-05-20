<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            AreasTableSeeder::class,
            RolesPermisosTableSeeder::class,
            UsersTableSeeder::class,
            ExpedientesTableSeeder::class,
            DocumentosTableSeeder::class,
        ]);
    }
}
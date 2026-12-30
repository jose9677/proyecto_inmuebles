<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rol::create([
            'description' => 'ADMINISTRADOR',
            'active' => true
        ]);

        Rol::create([
            'description' => 'AGENTE',
            'active' => true
        ]);

        Rol::create([
            'description' => 'CONSULTA',
            'active' => true
        ]);
    }
}

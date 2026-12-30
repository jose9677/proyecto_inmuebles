<?php

namespace Database\Seeders;

use App\Models\Action;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Action::create([
            'description' => 'CONSULTAR-USUARIOS',
            'active' => true,
            'module_id' => 1,
            'route' => 'api/auth',
            'method' => 'GET'
        ]);
    }
}

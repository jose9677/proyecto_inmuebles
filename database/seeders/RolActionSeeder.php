<?php

namespace Database\Seeders;

use App\Models\RolAction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         RolAction::create([
            'rol_id' => 1,
            'action_id' => 1
        ]);

    }
}

<?php

namespace Database\Seeders;

use App\Models\Equipe;
use Illuminate\Database\Seeder;

class EquipesSeeder extends Seeder
{
    public function run(): void
    {
        $equipes = [
            'EAGLE',
            'CPF',
            'STELLAR',
            'DYNAMICS',
            'FAES',
            'CARDIO',
        ];

        foreach ($equipes as $equipe) {
            Equipe::create([
                'nom' => $equipe,
                'company_id' => 1,
                'is_active' => true,
            ]);
        }
    }
}

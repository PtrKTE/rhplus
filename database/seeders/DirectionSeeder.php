<?php

namespace Database\Seeders;

use App\Models\Direction;
use Illuminate\Database\Seeder;

class DirectionSeeder extends Seeder
{
    public function run(): void
    {
        $directions = [
            ['code' => 'ADMI', 'libelle' => 'Administration'],
            ['code' => 'CPF', 'libelle' => 'CPF'],
            ['code' => 'EAGLE', 'libelle' => 'Eagle'],
            ['code' => 'STELLAR', 'libelle' => 'Stellar'],
            ['code' => 'DYNAMICS', 'libelle' => 'Dynamics'],
            ['code' => 'FAES', 'libelle' => 'FAES'],
            ['code' => 'CARDIO', 'libelle' => 'Cardio'],
        ];

        foreach ($directions as $direction) {
            Direction::create(array_merge($direction, [
                'company_id' => 1,
                'is_active' => true,
            ]));
        }
    }
}

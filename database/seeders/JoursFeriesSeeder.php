<?php

namespace Database\Seeders;

use App\Models\JourFerie;
use Illuminate\Database\Seeder;

class JoursFeriesSeeder extends Seeder
{
    public function run(): void
    {
        $joursFeries = [
            ['date' => '2025-01-01', 'libelle' => "Jour de l'An"],
            ['date' => '2025-03-30', 'libelle' => 'Aïd el-Fitr'],
            ['date' => '2025-04-18', 'libelle' => 'Vendredi saint'],
            ['date' => '2025-04-21', 'libelle' => 'Lundi de Pâques'],
            ['date' => '2025-05-01', 'libelle' => 'Fête du travail'],
            ['date' => '2025-05-29', 'libelle' => 'Ascension'],
            ['date' => '2025-06-07', 'libelle' => 'Aïd el-Adha / Tabaski'],
            ['date' => '2025-06-09', 'libelle' => 'Lundi de Pentecôte'],
            ['date' => '2025-08-07', 'libelle' => 'Fête nationale'],
            ['date' => '2025-08-15', 'libelle' => 'Assomption'],
            ['date' => '2025-09-05', 'libelle' => 'Maouloud'],
            ['date' => '2025-11-01', 'libelle' => 'Toussaint'],
            ['date' => '2025-11-15', 'libelle' => 'Journée nationale de la Paix'],
            ['date' => '2025-12-25', 'libelle' => 'Noël'],
        ];

        foreach ($joursFeries as $jour) {
            JourFerie::create(array_merge($jour, [
                'company_id' => 1,
                'recurrent' => true,
            ]));
        }
    }
}

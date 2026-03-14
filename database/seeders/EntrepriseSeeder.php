<?php

namespace Database\Seeders;

use App\Models\Entreprise;
use Illuminate\Database\Seeder;

class EntrepriseSeeder extends Seeder
{
    public function run(): void
    {
        Entreprise::create([
            'raison_sociale' => 'CONSULTING PHARMACEUTIQUE PROMOTION S.A.',
            'sigle' => 'C2P SA',
            'forme_juridique' => 'SA',
            'rccm' => 'CI-ABJ-2020-B-12345',
            'representant_legal' => 'Dr OULAI Hervé',
            'qualite_representant' => 'Administrateur Général',
            'telephone' => '27 22 43 79 59',
            'siege_social' => 'Abidjan-Cocody, Riviera 2 Les jardins',
            'secteur_activite' => 'Industrie pharmaceutique',
            'is_active' => true,
        ]);
    }
}

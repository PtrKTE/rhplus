<?php

namespace Database\Seeders;

use App\Models\Poste;
use Illuminate\Database\Seeder;

class PostesSeeder extends Seeder
{
    public function run(): void
    {
        $postes = [
            ['intitule' => 'Délégué Médical', 'categorie' => 6, 'salaire_base' => 128907],
            ['intitule' => 'Superviseur', 'categorie' => 6, 'salaire_base' => 200000],
            ['intitule' => 'Stagiaire DM', 'categorie' => 1, 'salaire_base' => 60000],
            ['intitule' => 'Directeur VM', 'categorie' => 8, 'salaire_base' => 500000],
            ['intitule' => 'Directrice Commerciale', 'categorie' => 8, 'salaire_base' => 500000],
            ['intitule' => 'Chef Produit', 'categorie' => 8, 'salaire_base' => 400000],
        ];

        foreach ($postes as $poste) {
            Poste::create(array_merge($poste, [
                'company_id' => 1,
            ]));
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\TypeAbsence;
use Illuminate\Database\Seeder;

class TypesAbsenceSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'AM', 'libelle' => 'Arrêt maladie', 'est_remunere' => true, 'justificatif_requis' => true],
            ['code' => 'CA', 'libelle' => 'Congés annuels', 'est_remunere' => true, 'justificatif_requis' => false],
            ['code' => 'AT', 'libelle' => 'Accident de travail', 'est_remunere' => true, 'justificatif_requis' => true],
            ['code' => 'PE', 'libelle' => 'Permission exceptionnelle', 'est_remunere' => true, 'justificatif_requis' => false],
            ['code' => 'AI', 'libelle' => 'Absence injustifiée', 'est_remunere' => false, 'justificatif_requis' => false],
            ['code' => 'CM', 'libelle' => 'Congé maternité', 'est_remunere' => true, 'justificatif_requis' => true],
            ['code' => 'CP', 'libelle' => 'Congé paternité', 'est_remunere' => true, 'justificatif_requis' => true],
            ['code' => 'MP', 'libelle' => 'Mise à pied', 'est_remunere' => false, 'justificatif_requis' => false],
        ];

        foreach ($types as $type) {
            TypeAbsence::create(array_merge($type, [
                'company_id' => 1,
            ]));
        }
    }
}

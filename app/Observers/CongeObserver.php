<?php
namespace App\Observers;

use App\Enums\StatutConge;
use App\Models\Conge;
use App\Models\SoldeConge;

class CongeObserver
{
    public function updated(Conge $conge): void
    {
        if ($conge->isDirty('statut') && $conge->statut === StatutConge::APPROUVE_RH) {
            $annee = $conge->date_debut->year;

            $solde = SoldeConge::firstOrCreate(
                [
                    'employe_id' => $conge->employe_id,
                    'company_id' => $conge->company_id,
                    'annee' => $annee,
                ],
                [
                    'jours_acquis' => 0,
                    'jours_pris' => 0,
                    'solde' => 0,
                ]
            );

            $solde->increment('jours_pris', $conge->nb_jours);
            $solde->update(['solde' => $solde->jours_acquis - $solde->jours_pris]);
        }
    }
}

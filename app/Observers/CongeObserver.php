<?php
namespace App\Observers;

use App\Enums\StatutConge;
use App\Models\Conge;
use App\Models\SoldeConge;
use App\Models\Utilisateur;
use App\Notifications\CongeApprouveNotification;
use App\Notifications\CongeRefuseNotification;

class CongeObserver
{
    public function updated(Conge $conge): void
    {
        if (! $conge->isDirty('statut')) {
            return;
        }

        $statut = $conge->statut;

        // Approuvé RH → décrémenter solde + notifier employé
        if ($statut === StatutConge::APPROUVE_RH) {
            $annee = $conge->date_debut->year;

            $solde = SoldeConge::firstOrCreate(
                [
                    'company_id' => $conge->company_id,
                    'employe_id' => $conge->employe_id,
                    'annee'      => $annee,
                ],
                [
                    'jours_acquis' => 26,
                    'jours_pris'   => 0,
                    'solde'        => 26,
                ]
            );

            $nbJours = (float) $conge->nb_jours;
            $solde->update([
                'jours_pris' => $solde->jours_pris + $nbJours,
                'solde'      => $solde->jours_acquis - ($solde->jours_pris + $nbJours),
            ]);

            // Notifier le compte utilisateur lié à l'employé
            $utilisateur = Utilisateur::where('employe_id', $conge->employe_id)->first();
            if ($utilisateur?->email) {
                $utilisateur->notify(new CongeApprouveNotification($conge));
            }
        }

        // Refusé → notifier employé
        if ($statut === StatutConge::REFUSE) {
            $utilisateur = Utilisateur::where('employe_id', $conge->employe_id)->first();
            if ($utilisateur?->email) {
                $utilisateur->notify(new CongeRefuseNotification($conge));
            }
        }

        // Annulé après approbation RH → recréditer le solde
        if ($statut === StatutConge::ANNULE) {
            $originalStatut = $conge->getOriginal('statut');
            if ($originalStatut === StatutConge::APPROUVE_RH->value || $originalStatut === StatutConge::APPROUVE_RH) {
                $annee = $conge->date_debut->year;
                $solde = SoldeConge::where('company_id', $conge->company_id)
                    ->where('employe_id', $conge->employe_id)
                    ->where('annee', $annee)
                    ->first();

                if ($solde) {
                    $nbJours = (float) $conge->nb_jours;
                    $solde->update([
                        'jours_pris' => max(0, $solde->jours_pris - $nbJours),
                        'solde'      => $solde->jours_acquis - max(0, $solde->jours_pris - $nbJours),
                    ]);
                }
            }
        }
    }
}

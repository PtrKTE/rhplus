<?php
namespace App\Observers;

use App\Enums\StatutContrat;
use App\Enums\TypeContrat;
use App\Models\Contrat;

class ContratObserver
{
    public function created(Contrat $contrat): void
    {
        $numero = sprintf(
            'CTR-%s-%s-%05d',
            now()->format('Y'),
            $contrat->company_id,
            $contrat->id
        );

        $contrat->withoutEvents(function () use ($contrat, $numero) {
            $contrat->update(['numero_contrat' => $numero]);
        });
    }

    public function updated(Contrat $contrat): void
    {
        if ($contrat->isDirty('statut') && $contrat->statut === StatutContrat::CONVERTI_CDI) {
            Contrat::withoutEvents(function () use ($contrat) {
                Contrat::create([
                    'company_id' => $contrat->company_id,
                    'employe_id' => $contrat->employe_id,
                    'partner_id' => $contrat->partner_id,
                    'type_contrat' => TypeContrat::CDI,
                    'statut' => StatutContrat::ACTIF,
                    'date_debut' => $contrat->date_fin ?? now(),
                    'poste_occupe' => $contrat->poste_occupe,
                    'lieu_travail' => $contrat->lieu_travail,
                    'superviseur_id' => $contrat->superviseur_id,
                    'salaire_base' => $contrat->salaire_base,
                    'anciennete' => $contrat->anciennete,
                    'sursalaire' => $contrat->sursalaire,
                    'autres_primes' => $contrat->autres_primes,
                    'total_brut' => $contrat->total_brut,
                    'retenue_its' => $contrat->retenue_its,
                    'retenue_ricf' => $contrat->retenue_ricf,
                    'retenue_cr' => $contrat->retenue_cr,
                    'total_retenues' => $contrat->total_retenues,
                    'premier_net' => $contrat->premier_net,
                    'indemnite_transport' => $contrat->indemnite_transport,
                    'salaire_net' => $contrat->salaire_net,
                    'nb_parts_igr' => $contrat->nb_parts_igr,
                ]);
            });
        }
    }
}

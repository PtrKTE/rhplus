<?php
namespace App\Observers;

use App\Models\Contrat;
use App\Enums\TypeContrat;
use App\Enums\StatutContrat;
use App\Enums\TypeAvenant;
use App\Enums\StatutAvenant;

class ContratObserver
{
    /**
     * Après création : génère le numéro de contrat automatique.
     * Format: CTR-{YYYY}-{company_id}-{id:05d}
     */
    public function created(Contrat $contrat): void
    {
        if (empty($contrat->numero_contrat) || $contrat->numero_contrat === '') {
            $numero = sprintf(
                'CTR-%s-%d-%05d',
                now()->format('Y'),
                $contrat->company_id,
                $contrat->id
            );

            $contrat->updateQuietly(['numero_contrat' => $numero]);
        }
    }

    /**
     * Applique les changements d'un avenant validé de type changement_poste :
     * met à jour employe.poste_id avec le nouveau poste de l'avenant.
     */
    public static function applyAvenantChangementPoste(\App\Models\Avenant $avenant): void
    {
        if (
            $avenant->type_avenant === TypeAvenant::CHANGEMENT_POSTE
            && $avenant->statut === StatutAvenant::VALIDE
            && $avenant->nouveau_poste_id
        ) {
            $avenant->employe?->updateQuietly(['poste_id' => $avenant->nouveau_poste_id]);
        }
    }

    /**
     * Après mise à jour : si le statut passe à converti_cdi,
     * crée automatiquement un nouveau contrat CDI.
     */
    public function updated(Contrat $contrat): void
    {
        if ($contrat->isDirty('statut') && $contrat->statut === StatutContrat::CONVERTI_CDI) {
            // Vérifier qu'un CDI n'existe pas déjà pour cet employé
            $cdiExiste = Contrat::withoutGlobalScopes()
                ->where('company_id', $contrat->company_id)
                ->where('employe_id', $contrat->employe_id)
                ->where('type_contrat', TypeContrat::CDI)
                ->where('statut', StatutContrat::ACTIF)
                ->exists();

            if (!$cdiExiste) {
                Contrat::withoutEvents(function () use ($contrat) {
                    $cdi = Contrat::create([
                        'company_id' => $contrat->company_id,
                        'employe_id' => $contrat->employe_id,
                        'partner_id' => $contrat->partner_id,
                        'type_contrat' => TypeContrat::CDI,
                        'numero_contrat' => '', // Will be auto-generated
                        'date_debut' => $contrat->date_fin ?? now(),
                        'date_fin' => null,
                        'statut' => StatutContrat::ACTIF,
                        'superviseur_id' => $contrat->superviseur_id,
                        'categorie' => $contrat->categorie,
                        'salaire_base' => $contrat->salaire_base,
                        'anciennete' => $contrat->anciennete,
                        'sursalaire' => $contrat->sursalaire,
                        'autres_primes' => $contrat->autres_primes,
                        'total_brut' => $contrat->total_brut,
                        'nb_parts_igr' => $contrat->nb_parts_igr,
                        'retenue_its' => $contrat->retenue_its,
                        'retenue_ricf' => $contrat->retenue_ricf,
                        'retenue_cr' => $contrat->retenue_cr,
                        'total_retenues' => $contrat->total_retenues,
                        'premier_net' => $contrat->premier_net,
                        'indemnite_transport' => $contrat->indemnite_transport,
                        'salaire_net' => $contrat->salaire_net,
                    ]);

                    // Generate contract number for the new CDI
                    $numero = sprintf('CTR-%s-%d-%05d', now()->format('Y'), $cdi->company_id, $cdi->id);
                    $cdi->updateQuietly(['numero_contrat' => $numero]);
                });
            }
        }
    }
}

<?php

namespace App\Observers;

use App\Enums\StatutAvenant;
use App\Enums\TypeAvenant;
use App\Models\Avenant;

class AvenantObserver
{
    /**
     * Après création : génère le numéro d'avenant automatique.
     * Format: AVN-{YYYY}-{company_id}-{id:05d}
     */
    public function created(Avenant $avenant): void
    {
        if (empty($avenant->numero_avenant)) {
            $numero = Avenant::genererNumero($avenant->company_id, $avenant->id);
            $avenant->updateQuietly(['numero_avenant' => $numero]);
        }
    }

    /**
     * Après mise à jour : si le statut passe à "valide" et le type est
     * changement_poste, met à jour le poste de l'employé.
     */
    public function updated(Avenant $avenant): void
    {
        if (
            $avenant->isDirty('statut')
            && $avenant->statut === StatutAvenant::VALIDE
        ) {
            ContratObserver::applyAvenantChangementPoste($avenant);
        }
    }
}

<?php

namespace App\Observers;

use App\Enums\StatutAbsence;
use App\Models\Absence;
use App\Models\Utilisateur;
use App\Notifications\AbsenceApprouveNotification;
use App\Notifications\AbsenceRefuseNotification;

class AbsenceObserver
{
    public function updated(Absence $absence): void
    {
        if (! $absence->isDirty('statut')) {
            return;
        }

        $statut = $absence->statut;

        // Approuvé RH → notifier l'employé
        if ($statut === StatutAbsence::APPROUVE_RH) {
            $utilisateur = Utilisateur::where('employe_id', $absence->employe_id)->first();
            if ($utilisateur?->email) {
                $utilisateur->notify(new AbsenceApprouveNotification($absence));
            }
        }

        // Refusé → notifier l'employé
        if ($statut === StatutAbsence::REFUSE) {
            $utilisateur = Utilisateur::where('employe_id', $absence->employe_id)->first();
            if ($utilisateur?->email) {
                $utilisateur->notify(new AbsenceRefuseNotification($absence));
            }
        }
    }
}

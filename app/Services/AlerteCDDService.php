<?php
namespace App\Services;

use App\Models\Contrat;
use App\Models\AlerteContrat;
use App\Enums\TypeContrat;
use App\Enums\StatutContrat;
use App\Enums\TypeAlerte;
use App\Notifications\AlerteCDDNotification;
use Carbon\Carbon;

class AlerteCDDService
{
    /**
     * Vérifie les échéances de tous les contrats CDD actifs
     * et crée des alertes J-15, J-10 et EXPIRE.
     */
    public function verifier(): void
    {
        $today = Carbon::today();

        // Contrats CDD actifs avec date de fin
        $contrats = Contrat::where('statut', StatutContrat::ACTIF)
            ->where('type_contrat', TypeContrat::CDD)
            ->whereNotNull('date_fin')
            ->with(['employe', 'entreprise'])
            ->get();

        foreach ($contrats as $contrat) {
            $dateFin = Carbon::parse($contrat->date_fin);
            $joursRestants = $today->diffInDays($dateFin, false);

            // Alerte J-15
            if ($joursRestants <= 15 && $joursRestants > 10) {
                $this->creerAlerte($contrat, TypeAlerte::J15);
            }

            // Alerte J-10
            if ($joursRestants <= 10 && $joursRestants > 0) {
                $this->creerAlerte($contrat, TypeAlerte::J10);
            }

            // Contrat expiré
            if ($joursRestants <= 0) {
                $this->creerAlerte($contrat, TypeAlerte::EXPIRE);

                // Mettre à jour le statut du contrat
                $contrat->update(['statut' => StatutContrat::TERMINE]);
            }
        }
    }

    /**
     * Crée une alerte si elle n'existe pas déjà pour ce contrat et ce type.
     */
    protected function creerAlerte(Contrat $contrat, TypeAlerte $type): void
    {
        $existe = AlerteContrat::where('contrat_id', $contrat->id)
            ->where('type_alerte', $type)
            ->exists();

        if (!$existe) {
            AlerteContrat::create([
                'company_id' => $contrat->company_id,
                'contrat_id' => $contrat->id,
                'type_alerte' => $type,
                'envoyee_le' => now(),
                'is_traitee' => false,
            ]);

            // Notifier l'employé si possible
            if ($contrat->employe && $contrat->employe->email_pro) {
                try {
                    $contrat->employe->notify(new AlerteCDDNotification($contrat, $type));
                } catch (\Exception $e) {
                    // Log silently, don't block the process
                    \Illuminate\Support\Facades\Log::warning("Notification alerte CDD échouée pour contrat {$contrat->id}: " . $e->getMessage());
                }
            }
        }
    }
}

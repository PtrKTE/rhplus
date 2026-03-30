<?php

namespace App\Filament\Widgets;

use App\Enums\StatutEmploye;
use App\Models\Absence;
use App\Models\BulletinPaie;
use App\Models\Employe;
use App\Models\Evaluation;
use App\Models\Formation;
use App\Models\JourFerie;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KpiRhWidget extends BaseWidget
{
    protected static ?int $sort = 10;

    protected static ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $now          = now();
        $moisCourant  = $now->month;
        $anneeCourante = $now->year;

        // --- 1. Taux d'absentéisme mois courant ---
        $effectifActif = Employe::where('statut', StatutEmploye::ACTIF)->count();
        $joursOuvres   = $this->calculerJoursOuvres($now->copy()->startOfMonth(), $now->copy()->endOfMonth());

        $nbJoursAbsence = Absence::whereMonth('date_debut', $moisCourant)
            ->whereYear('date_debut', $anneeCourante)
            ->sum('nb_jours');

        $denominateur   = $effectifActif > 0 && $joursOuvres > 0
            ? ($effectifActif * $joursOuvres)
            : 1;
        $tauxAbsenteisme = round(($nbJoursAbsence / $denominateur) * 100, 2);

        // --- 2. Turn-over annuel ---
        $sorties = Employe::where('statut', StatutEmploye::SORTI)
            ->whereYear('date_sortie', $anneeCourante)
            ->count();

        $effectifDebutAnnee = Employe::whereDate('date_embauche', '<=', Carbon::create($anneeCourante, 1, 1))
            ->where('statut', '!=', StatutEmploye::SORTI)
            ->count();
        $effectifMoyen  = $effectifDebutAnnee > 0 ? (($effectifDebutAnnee + $effectifActif) / 2) : 1;
        $tauxTurnover   = round(($sorties / $effectifMoyen) * 100, 2);

        // --- 3. Masse salariale mois courant ---
        $masseSalariale = BulletinPaie::where('periode_mois', $moisCourant)
            ->where('periode_annee', $anneeCourante)
            ->sum('total_brut');

        // --- 4. Coût moyen par employé ---
        $coutMoyen = $effectifActif > 0
            ? round($masseSalariale / $effectifActif, 0)
            : 0;

        // --- 5. Formations en cours ou planifiées ---
        $formationsActives = Formation::whereIn('statut', ['en_cours', 'planifie'])->count();

        // --- 6. Évaluations en attente ---
        $evaluationsEnAttente = Evaluation::whereIn('statut', ['brouillon', 'soumis'])->count();

        return [
            Stat::make('Taux d\'absentéisme', $tauxAbsenteisme . ' %')
                ->description('Mois courant')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color($tauxAbsenteisme > 5 ? 'danger' : ($tauxAbsenteisme > 2 ? 'warning' : 'success')),

            Stat::make('Turn-over annuel', $tauxTurnover . ' %')
                ->description('Année ' . $anneeCourante)
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color($tauxTurnover > 15 ? 'danger' : ($tauxTurnover > 8 ? 'warning' : 'success')),

            Stat::make('Masse salariale', number_format($masseSalariale, 0, ',', ' ') . ' FCFA')
                ->description('Mois courant (brut)')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            Stat::make('Coût moyen / employé', number_format($coutMoyen, 0, ',', ' ') . ' FCFA')
                ->description('Salaire brut moyen')
                ->descriptionIcon('heroicon-m-user')
                ->color('gray'),

            Stat::make('Formations actives', $formationsActives)
                ->description('En cours + planifiées')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('success'),

            Stat::make('Évaluations en attente', $evaluationsEnAttente)
                ->description('Brouillons + soumises')
                ->descriptionIcon('heroicon-m-star')
                ->color($evaluationsEnAttente > 0 ? 'warning' : 'success'),
        ];
    }

    /**
     * Calcule le nombre de jours ouvrés (lun–ven hors jours fériés) dans une période.
     */
    protected function calculerJoursOuvres(Carbon $debut, Carbon $fin): int
    {
        $periode = CarbonPeriod::create($debut, $fin);
        $joursFeries = JourFerie::whereBetween('date', [$debut->toDateString(), $fin->toDateString()])
            ->pluck('date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $count = 0;
        foreach ($periode as $jour) {
            if (! $jour->isWeekend() && ! in_array($jour->toDateString(), $joursFeries)) {
                $count++;
            }
        }

        return $count;
    }
}

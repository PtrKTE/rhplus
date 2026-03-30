<?php

namespace App\Filament\Direction\Widgets;

use App\Enums\StatutContrat;
use App\Enums\StatutEmploye;
use App\Enums\TypeContrat;
use App\Models\BulletinPaie;
use App\Models\Contrat;
use App\Models\Employe;
use App\Models\ObjectifCommercial;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DirectionStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $effectifActif = Employe::query()
            ->where('statut', StatutEmploye::ACTIF)
            ->count();

        $latestPeriod = BulletinPaie::query()
            ->selectRaw('periode_mois, periode_annee')
            ->orderByDesc('periode_annee')
            ->orderByDesc('periode_mois')
            ->first();

        $masseSalariale = 0;
        if ($latestPeriod) {
            $masseSalariale = BulletinPaie::query()
                ->where('periode_mois', $latestPeriod->periode_mois)
                ->where('periode_annee', $latestPeriod->periode_annee)
                ->sum('total_brut');
        }

        $contratsCddActifs = Contrat::query()
            ->where('type_contrat', TypeContrat::CDD)
            ->where('statut', StatutContrat::ACTIF)
            ->count();

        $tauxMoyen = ObjectifCommercial::query()
            ->where('annee', now()->year)
            ->avg('taux_realisation') ?? 0;

        return [
            Stat::make('Effectif actif', number_format($effectifActif, 0, ',', ' '))
                ->icon('heroicon-o-users')
                ->color('success'),
            Stat::make('Masse salariale brute', number_format($masseSalariale, 0, ',', ' ') . ' XOF')
                ->icon('heroicon-o-banknotes')
                ->color('warning'),
            Stat::make('Contrats CDD actifs', number_format($contratsCddActifs, 0, ',', ' '))
                ->icon('heroicon-o-document-text')
                ->color('info'),
            Stat::make('Taux moyen réalisation', number_format($tauxMoyen, 1, ',', ' ') . ' %')
                ->icon('heroicon-o-chart-bar')
                ->color('purple'),
        ];
    }
}

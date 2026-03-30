<?php

namespace App\Filament\Widgets;

use App\Models\Employe;
use App\Models\Contrat;
use App\Models\Conge;
use App\Models\BulletinPaie;
use App\Models\AlerteContrat;
use App\Enums\StatutEmploye;
use App\Enums\StatutContrat;
use App\Enums\StatutConge;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $effectifActif = Employe::where('statut', StatutEmploye::ACTIF)->count();
        $contratsActifs = Contrat::where('statut', StatutContrat::ACTIF)->count();
        $congesEnCours = Conge::whereIn('statut', [StatutConge::EN_ATTENTE, StatutConge::APPROUVE_MANAGER])->count();
        $alertesNonTraitees = AlerteContrat::where('is_traitee', false)->count();

        return [
            Stat::make('Effectif actif', $effectifActif)
                ->description('Employés en activité')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart($this->getEffectifTrend()),

            Stat::make('Contrats actifs', $contratsActifs)
                ->description('En cours de validité')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Congés en attente', $congesEnCours)
                ->description('À valider')
                ->descriptionIcon('heroicon-m-clock')
                ->color($congesEnCours > 0 ? 'warning' : 'success'),

            Stat::make('Alertes contrats', $alertesNonTraitees)
                ->description('Non traitées')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($alertesNonTraitees > 0 ? 'danger' : 'success'),
        ];
    }

    protected function getEffectifTrend(): array
    {
        // Simple trend: count employees hired per month for last 6 months
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $data[] = Employe::where('statut', StatutEmploye::ACTIF)
                ->whereYear('date_embauche', '<=', $date->year)
                ->whereMonth('date_embauche', '<=', $date->month)
                ->count();
        }
        return $data;
    }
}

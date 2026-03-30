<?php
namespace App\Filament\Direction\Widgets;

use App\Enums\StatutBulletin;
use App\Enums\StatutConge;
use App\Models\BulletinPaie;
use App\Models\Contrat;
use App\Models\Conge;
use App\Models\Employe;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsDirectionWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalEffectif = Employe::count();

        $masseSalariale = BulletinPaie::query()
            ->where('periode_mois', now()->month)
            ->where('periode_annee', now()->year)
            ->where('statut', '!=', StatutBulletin::BROUILLON->value)
            ->sum('salaire_net');

        $contratsExpirant = Contrat::query()
            ->whereNotNull('date_fin')
            ->whereBetween('date_fin', [now(), now()->addDays(30)])
            ->count();

        $congesEnCours = Conge::query()
            ->where('statut', StatutConge::APPROUVE_RH)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->count();

        return [
            Stat::make('Effectif total', number_format($totalEffectif, 0, ',', ' '))
                ->description('Tous statuts confondus')
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Masse salariale du mois', number_format($masseSalariale, 0, ',', ' ') . ' F')
                ->description('Salaires nets — ' . now()->translatedFormat('F Y'))
                ->icon('heroicon-o-banknotes')
                ->color('success'),
            Stat::make('Contrats expirant sous 30 j', number_format($contratsExpirant, 0, ',', ' '))
                ->description('Échéances proches')
                ->icon('heroicon-o-document-text')
                ->color('warning'),
            Stat::make('Congés en cours', number_format($congesEnCours, 0, ',', ' '))
                ->description('Approuvés RH, actifs aujourd\'hui')
                ->icon('heroicon-o-calendar')
                ->color('info'),
        ];
    }
}

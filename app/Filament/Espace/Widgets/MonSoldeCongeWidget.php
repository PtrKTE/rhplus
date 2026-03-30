<?php
namespace App\Filament\Espace\Widgets;

use App\Models\SoldeConge;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MonSoldeCongeWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $annee = now()->year;
        $employe_id = auth()->user()?->employe_id;

        $solde = SoldeConge::where('employe_id', $employe_id)
            ->where('annee', $annee)
            ->first();

        $acquis = $solde?->jours_acquis ?? 26;
        $pris   = $solde?->jours_pris ?? 0;
        $reste  = $solde?->solde ?? ($acquis - $pris);

        return [
            Stat::make('Jours acquis ' . $annee, number_format($acquis, 1))
                ->description('Droits de l\'année')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),

            Stat::make('Jours pris', number_format($pris, 1))
                ->description('Congés validés')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('warning'),

            Stat::make('Solde restant', number_format($reste, 1))
                ->description('Jours disponibles')
                ->descriptionIcon('heroicon-m-sun')
                ->color($reste > 5 ? 'success' : 'danger'),
        ];
    }
}

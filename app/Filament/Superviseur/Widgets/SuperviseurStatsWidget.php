<?php

namespace App\Filament\Superviseur\Widgets;

use App\Enums\StatutConge;
use App\Models\Absence;
use App\Models\Conge;
use App\Models\Employe;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SuperviseurStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $employeId = auth()->user()?->employe_id;

        $teamCount = Employe::query()
            ->where(function ($query) use ($employeId) {
                $query->where('superviseur_id', $employeId)
                    ->orWhereHas('equipe', fn ($q) => $q->where('superviseur_id', $employeId));
            })
            ->count();

        $pendingLeaves = Conge::query()
            ->where('statut', StatutConge::EN_ATTENTE)
            ->whereHas('employe', fn ($q) => $q->where('superviseur_id', $employeId))
            ->count();

        $monthAbsences = Absence::query()
            ->whereHas('employe', fn ($q) => $q->where('superviseur_id', $employeId))
            ->whereMonth('date_debut', now()->month)
            ->whereYear('date_debut', now()->year)
            ->count();

        return [
            Stat::make('Membres de l\'équipe', $teamCount)
                ->description('Collaborateurs sous votre supervision')
                ->icon('heroicon-o-user-group')
                ->color('success'),
            Stat::make('Congés en attente', $pendingLeaves)
                ->description('Demandes à valider')
                ->icon('heroicon-o-clock')
                ->color('warning'),
            Stat::make('Absences ce mois', $monthAbsences)
                ->description('Absences enregistrées')
                ->icon('heroicon-o-calendar')
                ->color('info'),
        ];
    }
}

<?php

namespace App\Filament\Widgets;

use App\Models\Employe;
use App\Models\Direction;
use App\Enums\StatutEmploye;
use Filament\Widgets\ChartWidget;

class EffectifParDirectionChart extends ChartWidget
{
    protected static ?string $heading = 'Répartition par direction';
    protected static ?int $sort = 2;
    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $directions = Direction::withCount(['employes' => function ($query) {
            $query->where('statut', StatutEmploye::ACTIF);
        }])->get();

        $colors = [
            '#3b82f6', '#ef4444', '#10b981', '#f59e0b',
            '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16',
        ];

        return [
            'datasets' => [
                [
                    'data' => $directions->pluck('employes_count')->toArray(),
                    'backgroundColor' => array_slice($colors, 0, $directions->count()),
                ],
            ],
            'labels' => $directions->pluck('libelle')->toArray(),
        ];
    }
}

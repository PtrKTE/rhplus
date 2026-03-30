<?php

namespace App\Filament\Direction\Widgets;

use App\Models\ObjectifCommercial;
use Filament\Widgets\ChartWidget;

class ObjectifsChart extends ChartWidget
{
    protected static ?string $heading = 'Objectifs vs Réalisations (période en cours)';

    protected static ?int $sort = 2;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $currentYear = now()->year;
        $currentMonth = now()->month;

        $objectifs = ObjectifCommercial::query()
            ->with('employe')
            ->where('annee', $currentYear)
            ->where('mois', $currentMonth)
            ->get();

        $labels = $objectifs->map(fn ($o) => $o->employe?->nom_complet ?? 'N/A')->toArray();
        $objectifValues = $objectifs->pluck('objectif_fcfa')->map(fn ($v) => (float) $v)->toArray();
        $realiseValues = $objectifs->pluck('realise_fcfa')->map(fn ($v) => (float) $v)->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Objectif (FCFA)',
                    'data' => $objectifValues,
                    'backgroundColor' => 'rgba(139, 92, 246, 0.6)',
                    'borderColor' => 'rgb(139, 92, 246)',
                ],
                [
                    'label' => 'Réalisé (FCFA)',
                    'data' => $realiseValues,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.6)',
                    'borderColor' => 'rgb(34, 197, 94)',
                ],
            ],
            'labels' => $labels,
        ];
    }
}

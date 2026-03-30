<?php

namespace App\Filament\Widgets;

use App\Enums\StatutEmploye;
use App\Models\Employe;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class PyramideAgesWidget extends ChartWidget
{
    protected static ?string $heading = 'Pyramide des âges';

    protected static ?int $sort = 12;

    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $employes = Employe::where('statut', StatutEmploye::ACTIF)
            ->whereNotNull('date_naissance')
            ->get(['date_naissance']);

        $tranches = [
            '<25'   => 0,
            '25-35' => 0,
            '36-45' => 0,
            '46-55' => 0,
            '>55'   => 0,
        ];

        foreach ($employes as $employe) {
            $age = Carbon::parse($employe->date_naissance)->age;

            if ($age < 25) {
                $tranches['<25']++;
            } elseif ($age <= 35) {
                $tranches['25-35']++;
            } elseif ($age <= 45) {
                $tranches['36-45']++;
            } elseif ($age <= 55) {
                $tranches['46-55']++;
            } else {
                $tranches['>55']++;
            }
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Nombre d\'employés',
                    'data'            => array_values($tranches),
                    'backgroundColor' => [
                        '#3b82f6',
                        '#10b981',
                        '#f59e0b',
                        '#8b5cf6',
                        '#ef4444',
                    ],
                    'borderRadius'    => 4,
                ],
            ],
            'labels' => array_keys($tranches),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y', // barres horizontales
            'plugins'   => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'x' => [
                    'ticks' => ['precision' => 0],
                    'title' => ['display' => true, 'text' => 'Nombre d\'employés'],
                ],
            ],
        ];
    }
}

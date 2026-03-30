<?php

namespace App\Filament\Widgets;

use App\Models\BulletinPaie;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MasseSalarialeChart extends ChartWidget
{
    protected static ?string $heading = 'Masse salariale mensuelle';
    protected static ?int $sort = 3;
    protected static ?string $maxHeight = '300px';
    protected int | string | array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $annee = now()->year;

        $data = BulletinPaie::where('periode_annee', $annee)
            ->select('periode_mois', DB::raw('SUM(total_brut) as total_brut'), DB::raw('SUM(salaire_net) as total_net'))
            ->groupBy('periode_mois')
            ->orderBy('periode_mois')
            ->get();

        $moisLabels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];

        $brutParMois = array_fill(0, 12, 0);
        $netParMois = array_fill(0, 12, 0);

        foreach ($data as $row) {
            $brutParMois[$row->periode_mois - 1] = (float) $row->total_brut;
            $netParMois[$row->periode_mois - 1] = (float) $row->total_net;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Brut',
                    'data' => $brutParMois,
                    'backgroundColor' => '#3b82f6',
                ],
                [
                    'label' => 'Net',
                    'data' => $netParMois,
                    'backgroundColor' => '#10b981',
                ],
            ],
            'labels' => $moisLabels,
        ];
    }
}

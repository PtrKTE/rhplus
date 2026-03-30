<?php

namespace App\Filament\Widgets;

use App\Enums\StatutEmploye;
use App\Models\Absence;
use App\Models\Employe;
use App\Models\JourFerie;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class TauxAbsenteismeChart extends ChartWidget
{
    protected static ?string $heading = 'Évolution du taux d\'absentéisme (6 derniers mois)';

    protected static ?int $sort = 11;

    protected static ?string $maxHeight = '300px';

    protected int | string | array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $labels = [];
        $taux   = [];

        $moisLabels = [
            1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr',
            5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Aoû',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc',
        ];

        for ($i = 5; $i >= 0; $i--) {
            $date   = now()->subMonths($i);
            $debut  = $date->copy()->startOfMonth();
            $fin    = $date->copy()->endOfMonth();

            $effectif     = Employe::where('statut', StatutEmploye::ACTIF)->count();
            $joursOuvres  = $this->calculerJoursOuvres($debut, $fin);

            $nbJoursAbsence = Absence::whereMonth('date_debut', $date->month)
                ->whereYear('date_debut', $date->year)
                ->sum('nb_jours');

            $denominateur = $effectif > 0 && $joursOuvres > 0
                ? ($effectif * $joursOuvres)
                : 1;

            $labels[] = $moisLabels[$date->month] . ' ' . $date->year;
            $taux[]   = round(($nbJoursAbsence / $denominateur) * 100, 2);
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Taux d\'absentéisme (%)',
                    'data'            => $taux,
                    'borderColor'     => '#ef4444',
                    'backgroundColor' => 'rgba(239,68,68,0.1)',
                    'fill'            => true,
                    'tension'         => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function calculerJoursOuvres(Carbon $debut, Carbon $fin): int
    {
        $periode     = CarbonPeriod::create($debut, $fin);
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

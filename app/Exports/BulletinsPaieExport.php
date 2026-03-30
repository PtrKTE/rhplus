<?php
namespace App\Exports;

use App\Models\BulletinPaie;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BulletinsPaieExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    protected array $moisLabels = [
        1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',5=>'Mai',6=>'Juin',
        7=>'Juillet',8=>'Août',9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre',
    ];

    public function __construct(
        protected int $annee,
        protected ?int $mois = null,
        protected ?int $employeId = null
    ) {}

    public function query()
    {
        $query = BulletinPaie::with('employe')
            ->where('periode_annee', $this->annee)
            ->orderBy('periode_mois')
            ->orderByJoin('employes.nom');

        if ($this->mois) {
            $query->where('periode_mois', $this->mois);
        }
        if ($this->employeId) {
            $query->where('employe_id', $this->employeId);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Matricule', 'Employé', 'Mois', 'Année',
            'Salaire Base', 'Ancienneté', 'Sursalaire', 'Primes',
            'Déd. Absences', 'Total Brut',
            'ITS/CN', 'RICF', 'CNPS Salarié',
            'Total Retenues', '1er Net', 'Ind. Transport', 'Net à Payer',
            'CNPS Patronal', 'Statut',
        ];
    }

    public function map($bulletin): array
    {
        return [
            $bulletin->employe?->matricule,
            $bulletin->employe?->nom_complet,
            $this->moisLabels[$bulletin->periode_mois] ?? $bulletin->periode_mois,
            $bulletin->periode_annee,
            $bulletin->salaire_base,
            $bulletin->anciennete,
            $bulletin->sursalaire,
            $bulletin->primes,
            $bulletin->deduction_absence,
            $bulletin->total_brut,
            $bulletin->retenue_its,
            $bulletin->retenue_ricf,
            $bulletin->retenue_cr,
            $bulletin->total_retenues,
            $bulletin->premier_net,
            $bulletin->indemnite_transport,
            $bulletin->salaire_net,
            $bulletin->cnps_patronal,
            $bulletin->statut?->value,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1e3a5f']],
            ],
        ];
    }

    public function title(): string
    {
        return 'Bulletins ' . $this->annee;
    }
}

<?php
namespace App\Exports;

use App\Models\ObjectifCommercial;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ObjectifsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    protected array $moisLabels = [
        1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',5=>'Mai',6=>'Juin',
        7=>'Juillet',8=>'Août',9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre',
    ];

    public function __construct(
        protected ?int $annee = null,
        protected ?int $mois = null,
        protected ?int $employeId = null
    ) {}

    public function query()
    {
        $query = ObjectifCommercial::with(['employe.direction', 'employe.equipe'])
            ->orderBy('annee')
            ->orderBy('mois')
            ->orderBy('employe_id');

        if ($this->annee) {
            $query->where('annee', $this->annee);
        }
        if ($this->mois) {
            $query->where('mois', $this->mois);
        }
        if ($this->employeId) {
            $query->where('employe_id', $this->employeId);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Matricule', 'Employé', 'Direction', 'Équipe',
            'Période', 'Mois', 'Année',
            'Produit', 'Zone',
            'Objectif FCFA', 'Réalisé FCFA', 'Taux Réalisation %',
            'Alerte Faute',
        ];
    }

    public function map($objectif): array
    {
        return [
            $objectif->employe?->matricule,
            $objectif->employe?->nom_complet,
            $objectif->employe?->direction?->libelle,
            $objectif->employe?->equipe?->nom,
            $objectif->periode,
            $this->moisLabels[$objectif->mois] ?? $objectif->mois,
            $objectif->annee,
            $objectif->produit,
            $objectif->zone,
            $objectif->objectif_fcfa,
            $objectif->realise_fcfa,
            $objectif->taux_realisation,
            $objectif->alerte_faute ? 'Oui' : 'Non',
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
        $label = 'Objectifs';
        if ($this->annee) {
            $label .= ' ' . $this->annee;
        }
        return $label;
    }
}

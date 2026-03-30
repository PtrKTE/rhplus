<?php
namespace App\Exports;

use App\Models\Employe;
use App\Enums\StatutEmploye;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithDefaultStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Style;

class EmployesExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    public function __construct(
        protected ?string $statut = null,
        protected ?int $directionId = null
    ) {}

    public function query()
    {
        $query = Employe::with(['poste','direction','service','equipe'])
            ->orderBy('nom');

        if ($this->statut) {
            $query->where('statut', $this->statut);
        }
        if ($this->directionId) {
            $query->where('direction_id', $this->directionId);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Matricule', 'Nom', 'Prénoms', 'Genre', 'Date Naissance',
            'Nationalité', 'Situation Familiale', 'Nb Enfants',
            'Poste', 'Direction', 'Service', 'Équipe',
            'Statut', 'Date Embauche', 'Ancienneté (ans)',
            'Téléphone', 'Email Pro',
            'N° CNPS', 'N° CMU',
            'Banque', 'Compte Bancaire',
        ];
    }

    public function map($employe): array
    {
        return [
            $employe->matricule,
            $employe->nom,
            $employe->prenoms,
            $employe->genre?->value,
            $employe->date_naissance?->format('d/m/Y'),
            $employe->nationalite,
            $employe->situation_familiale,
            $employe->nb_enfants,
            $employe->poste?->intitule,
            $employe->direction?->libelle,
            $employe->service?->libelle,
            $employe->equipe?->nom,
            $employe->statut?->value,
            $employe->date_embauche?->format('d/m/Y'),
            $employe->anciennete_ans,
            $employe->telephone,
            $employe->email_pro,
            $employe->num_cnps,
            $employe->num_cmu,
            $employe->banque_nom,
            $employe->banque_compte,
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
        return 'Employés';
    }
}

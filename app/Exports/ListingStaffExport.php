<?php
namespace App\Exports;

use App\Models\Employe;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ListingStaffExport implements FromCollection, WithHeadings, WithStyles
{
    private int $companyId;

    public function __construct(int $companyId)
    {
        $this->companyId = $companyId;
    }

    public function collection(): Collection
    {
        return Employe::where('company_id', $this->companyId)
            ->with(['poste', 'direction', 'service', 'equipe', 'superviseur',
                    'contrats' => fn ($q) => $q->where('statut', 'actif')->latest('date_debut')])
            ->orderBy('nom')
            ->get()
            ->map(function (Employe $e) {
                $contrat = $e->contrats->first();
                return [
                    $e->matricule,
                    $e->nom,
                    $e->prenoms,
                    $e->nationalite,
                    $e->situation_familiale,
                    $e->nb_enfants,
                    $e->nb_parts_igr,
                    $e->telephone,
                    $e->email_pro,
                    $e->date_naissance?->format('d/m/Y'),
                    $e->lieu_naissance,
                    $e->adresse,
                    $contrat?->type_contrat?->value ?? '',
                    $e->date_embauche?->format('d/m/Y'),
                    $contrat?->date_fin?->format('d/m/Y'),
                    $e->superviseur?->nom_complet ?? '',
                    $contrat?->categorie ?? '',
                    $e->qualification,
                    $e->site_travail,
                    $e->num_cnps,
                    $e->num_cmu,
                    $e->nb_personnes_cmu,
                    $e->date_sortie?->format('d/m/Y'),
                    $e->motif_sortie,
                    $e->couverture_maladie,
                    $e->categorie_professionnelle,
                    $contrat?->salaire_base ?? '',
                    $contrat?->sursalaire ?? '',
                    $contrat?->prime_responsabilite ?? '',
                    $contrat?->prime_logement ?? '',
                    $contrat?->prime_fonction ?? '',
                    $contrat?->salaire_net ?? '',
                    $e->poste?->intitule,
                    $e->direction?->libelle,
                    $e->genre?->value,
                    $e->banque_code,
                    $e->banque_guichet,
                    $e->banque_compte,
                    $e->banque_cle,
                    $e->banque_nom,
                    $e->equipe?->nom,
                    $e->laboratoire,
                    $e->contact_urgence_tel,
                    $e->contact_urgence_lien,
                    $e->anciennete_ans,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Matricule', 'Nom', 'Prénoms', 'Nationalité', 'Situation Familiale',
            'Nb enfants', 'Nb Parts', 'Contact', 'Email', 'Date de naissance',
            'Lieu de naissance', 'Domicile', 'Nature du contrat', "Date d'entrée",
            'Fin de contrat', 'Manager', 'Catégorie', 'Qualification', 'Site de travail',
            'N° CNPS', 'N° CMU', 'Nbre Pers. CMU', 'Date de sortie', 'Nature de sortie',
            'Couverture Maladie', 'Catégorie professionnelle', 'Salaire Catégoriel',
            'Sursalaire', 'Prime responsabilité', 'Prime logement', 'Prime fonction',
            'Salaire Net', 'Fonction', 'Département', 'Genre',
            'Code Banque', 'Guichet', 'N° Compte', 'Clé RIB', 'Banque',
            'Équipe', 'Laboratoire', 'Contact urgence', 'Lien contact', 'Ancienneté (ans)',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => '1D4ED8']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}

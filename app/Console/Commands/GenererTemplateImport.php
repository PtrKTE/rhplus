<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GenererTemplateImport extends Command
{
    protected $signature   = 'rhplus:template-import';
    protected $description = 'Génère le template Excel pour l\'import des employés';

    public function handle(): void
    {
        Excel::store(new class implements FromArray, WithHeadings, WithStyles {
            public function array(): array
            {
                return [
                    [
                        'EMP001', 'KOUASSI', 'Aya Marie', 'F', 'Délégué Médical',
                        'ADMI', 'Commercial', '01/01/1990', '15/06/2020',
                        '0700000000', '', 'aya.kouassi@c2psa.ci', '',
                        'Abidjan Cocody', 'Marié(e)', 2, 3.0,
                        'CI-00000001', '01/01/2022', 'CNPS-12345', 'CMU-12345', 1, 'CAMU',
                        'SGBCI', 'CI008', '1094', 'CI123456789', '78',
                        'Abidjan', 'ADMI', 'CM', 'CADRE MOYEN',
                        'Jean KOUASSI', '0700000001', 'Père',
                    ],
                ];
            }

            public function headings(): array
            {
                return [
                    'matricule', 'nom', 'prenoms', 'genre', 'poste',
                    'direction', 'service', 'date_naissance', 'date_embauche',
                    'telephone', 'telephone2', 'email_pro', 'email_perso',
                    'adresse', 'situation_familiale', 'nb_enfants', 'nb_parts_igr',
                    'cni_numero', 'cni_date', 'num_cnps', 'num_cmu', 'nb_personnes_cmu', 'couverture_maladie',
                    'banque_nom', 'banque_code', 'banque_guichet', 'banque_compte', 'banque_cle',
                    'site_travail', 'laboratoire', 'qualification', 'categorie_professionnelle',
                    'contact_urgence_nom', 'contact_urgence_tel', 'contact_urgence_lien',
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
        }, 'templates/template_import_employes.xlsx', 'public');

        $this->info("Template généré : storage/app/public/templates/template_import_employes.xlsx");
    }
}

<?php
namespace App\Services;

use App\Models\Contrat;
use App\Enums\TypeContrat;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\Style\Table;
use PhpOffice\PhpWord\IOFactory;
use Barryvdh\DomPDF\Facade\Pdf;

class ContratGenerator
{
    public function generate(Contrat $contrat): string
    {
        $contrat->load(['employe.poste','employe.direction','partenaire']);
        $employe   = $contrat->employe;
        $entreprise = \App\Models\Entreprise::find($contrat->company_id);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection([
            'marginTop'    => 1000,
            'marginBottom' => 1000,
            'marginLeft'   => 1200,
            'marginRight'  => 1200,
        ]);

        // Title style
        $phpWord->addTitleStyle(1, ['bold' => true, 'size' => 14, 'allCaps' => true], ['alignment' => 'center', 'spaceAfter' => 200]);
        $phpWord->addTitleStyle(2, ['bold' => true, 'size' => 11], ['spaceAfter' => 100]);

        // Header
        $section->addText($entreprise->raison_sociale, ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addText($entreprise->siege_social, ['size' => 10], ['alignment' => 'center']);
        $section->addText('RCCM : ' . $entreprise->rccm, ['size' => 10], ['alignment' => 'center']);
        $section->addTextBreak(1);

        // Contract title
        $typeLabel = match($contrat->type_contrat) {
            TypeContrat::CDD        => 'CONTRAT À DURÉE DÉTERMINÉE',
            TypeContrat::CDI        => 'CONTRAT À DURÉE INDÉTERMINÉE',
            TypeContrat::STAGE_PRO  => 'CONTRAT DE STAGE PROFESSIONNEL',
            TypeContrat::STAGE_ECOLE=> 'CONVENTION DE STAGE SCOLAIRE',
        };

        $section->addTitle($typeLabel, 1);
        $section->addText('N° ' . $contrat->numero_contrat, ['bold' => true, 'size' => 11], ['alignment' => 'center']);
        $section->addTextBreak(1);

        // Parties
        $section->addTitle('ENTRE LES SOUSSIGNÉS :', 2);
        $section->addText(
            $entreprise->raison_sociale . ', ' . ($entreprise->forme_juridique ?? '') .
            ', dont le siège social est sis à ' . $entreprise->siege_social .
            ', RCCM N° ' . $entreprise->rccm .
            ', représentée par ' . $entreprise->representant_legal .
            ', en sa qualité de ' . $entreprise->qualite_representant .
            ', ci-après dénommée « L\'Employeur »,',
            ['size' => 11], ['spaceAfter' => 100]
        );
        $section->addText('D\'une part,', ['bold' => true]);
        $section->addTextBreak(1);
        $section->addText('ET :', ['bold' => true]);
        $section->addText(
            'M./Mme ' . $employe->prenoms . ' ' . $employe->nom .
            ', né(e) le ' . ($employe->date_naissance?->format('d/m/Y') ?? '___') .
            ' à ' . ($employe->lieu_naissance ?? '___') .
            ', de nationalité ' . ($employe->nationalite ?? 'Ivoirienne') .
            ', titulaire de la CNI N° ' . ($employe->cni_numero ?? '___') .
            ', ci-après dénommé(e) « Le Salarié »,',
            ['size' => 11], ['spaceAfter' => 100]
        );
        $section->addText('D\'autre part,', ['bold' => true]);
        $section->addTextBreak(1);

        // Articles
        $section->addTitle('IL A ÉTÉ CONVENU CE QUI SUIT :', 2);
        $section->addTextBreak(1);

        // Article 1 - Engagement
        $section->addTitle('Article 1 : Engagement', 2);
        if ($contrat->type_contrat === TypeContrat::CDD) {
            $section->addText(
                'L\'Employeur engage le Salarié en qualité de ' . ($employe->poste?->intitule ?? '___') .
                ' pour une durée déterminée du ' . $contrat->date_debut?->format('d/m/Y') .
                ' au ' . $contrat->date_fin?->format('d/m/Y') . '.',
                ['size' => 11]
            );
        } else {
            $section->addText(
                'L\'Employeur engage le Salarié en qualité de ' . ($employe->poste?->intitule ?? '___') .
                ' à compter du ' . $contrat->date_debut?->format('d/m/Y') .
                ' pour une durée indéterminée.',
                ['size' => 11]
            );
        }

        // Article 2 - Rémunération
        $section->addTextBreak(1);
        $section->addTitle('Article 2 : Rémunération', 2);
        $section->addText(
            'En contrepartie de son travail, le Salarié percevra une rémunération mensuelle brute de ' .
            number_format((float)$contrat->salaire_base, 0, ',', ' ') . ' FCFA ' .
            'correspondant à la catégorie ' . ($contrat->categorie ?? '___') .
            ' de la convention collective applicable.',
            ['size' => 11]
        );

        // Article 3 - Lieu de travail
        $section->addTextBreak(1);
        $section->addTitle('Article 3 : Lieu de travail', 2);
        $section->addText(
            'Le lieu de travail est fixé à ' . ($employe->site_travail ?? $entreprise->siege_social ?? '___') . '.',
            ['size' => 11]
        );

        // Article 4 - Période d'essai (CDD/CDI)
        if (in_array($contrat->type_contrat, [TypeContrat::CDD, TypeContrat::CDI])) {
            $section->addTextBreak(1);
            $section->addTitle('Article 4 : Période d\'essai', 2);
            $dureeEssai = $contrat->type_contrat === TypeContrat::CDI ? '3 mois' : '1 mois';
            $section->addText(
                'Le présent contrat est soumis à une période d\'essai de ' . $dureeEssai .
                ', renouvelable une fois.',
                ['size' => 11]
            );
        }

        // Signatures
        $section->addTextBreak(2);
        $sigDateLabel = 'Fait à ' . ($entreprise->siege_social ?? 'Abidjan') .
            ', le ' . ($contrat->signe_le?->format('d/m/Y') ?? now()->format('d/m/Y'));
        $section->addText($sigDateLabel, ['size' => 11], ['alignment' => 'center']);
        $section->addTextBreak(2);

        $tableStyle = ['width' => 9000, 'unit' => 'dxa', 'borderSize' => 0, 'borderColor' => 'FFFFFF'];
        $table = $section->addTable($tableStyle);
        $table->addRow();
        $cell1 = $table->addCell(4500);
        $cell1->addText("L'Employeur", ['bold' => true], ['alignment' => 'center']);
        $cell1->addText($entreprise->representant_legal, [], ['alignment' => 'center']);
        $cell1->addTextBreak(3);
        $cell1->addText('___________________________', [], ['alignment' => 'center']);

        $cell2 = $table->addCell(4500);
        $cell2->addText("Le Salarié", ['bold' => true], ['alignment' => 'center']);
        $cell2->addText($employe->prenoms . ' ' . $employe->nom, [], ['alignment' => 'center']);
        $cell2->addTextBreak(3);
        $cell2->addText('___________________________', [], ['alignment' => 'center']);

        // Save
        $filename = 'CONTRAT_' . $contrat->numero_contrat . '_' . strtoupper($employe->nom) . '.docx';
        $path = storage_path('app/public/contrats/' . $filename);

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($path);

        $relativePath = 'contrats/' . $filename;
        $contrat->update(['docx_path' => $relativePath]);

        return $relativePath;
    }
}

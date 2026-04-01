<?php

namespace Database\Seeders;

use App\Models\Direction;
use App\Models\Entreprise;
use App\Models\Equipe;
use App\Models\Partenaire;
use App\Models\Poste;
use Illuminate\Database\Seeder;

class CpfFaesSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────────────────────────────────
        // 1. ENTREPRISE CPF
        // ─────────────────────────────────────────────────────────────────────
        $cpf = Entreprise::firstOrCreate(
            ['sigle' => 'CPF'],
            [
                'raison_sociale'       => 'CONSULTING PHARMACEUTIQUE & FORMATION',
                'forme_juridique'      => 'SARL',
                'rccm'                 => 'CI-ABJ-2020-B-67890',
                'representant_legal'   => 'Direction CPF',
                'qualite_representant' => 'Directeur Général',
                'telephone'            => '',
                'siege_social'         => 'Abidjan, Côte d\'Ivoire',
                'secteur_activite'     => 'Industrie pharmaceutique',
                'is_active'            => true,
            ]
        );

        $this->command->info("✅ Entreprise CPF  → ID {$cpf->id}");

        // ─────────────────────────────────────────────────────────────────────
        // 2. PARTENAIRE FAES (rattaché à C2P — company_id = 1)
        // ─────────────────────────────────────────────────────────────────────
        $c2pId = Entreprise::where('sigle', 'C2P SA')->value('id') ?? 1;

        $faes = Partenaire::firstOrCreate(
            ['raison_sociale' => 'FAES', 'company_id' => $c2pId],
            [
                'pays'      => 'Côte d\'Ivoire',
                'is_active' => true,
            ]
        );

        $this->command->info("✅ Partenaire FAES → ID {$faes->id} (rattaché à C2P id={$c2pId})");

        // ─────────────────────────────────────────────────────────────────────
        // 3. DIRECTIONS C2P (manquantes — les équipes du terrain)
        // ─────────────────────────────────────────────────────────────────────
        $directionsC2P = [
            ['code' => 'COM', 'libelle' => 'COMMERCIAL ET MARKETING'],
            ['code' => 'DG',  'libelle' => 'DIRECTION GENERAL'],
            ['code' => 'CPT', 'libelle' => 'COMPTABILITE'],
            ['code' => 'RH',  'libelle' => 'RESSOURCES HUMAINES'],
        ];

        foreach ($directionsC2P as $d) {
            Direction::firstOrCreate(
                ['company_id' => $c2pId, 'libelle' => $d['libelle']],
                ['code' => $d['code'], 'is_active' => true]
            );
        }

        $this->command->info('✅ Directions C2P créées/vérifiées');

        // ─────────────────────────────────────────────────────────────────────
        // 4. POSTES C2P (tous les intitulés présents dans le fichier RH)
        // ─────────────────────────────────────────────────────────────────────
        // categorie = niveau de la grille conventionnelle (1=employé → 8=cadre dirigeant)
        $postesC2P = [
            ['intitule' => 'DELEGUE(E) MEDICAL(E)',              'categorie' => 6, 'salaire_base' => 128907],
            ['intitule' => 'SUPERVISEUR',                        'categorie' => 7, 'salaire_base' => 200000],
            ['intitule' => 'ASSISTANTE DE DIRECTION',            'categorie' => 7, 'salaire_base' => 180000],
            ['intitule' => 'ASSISTANTE RH',                      'categorie' => 6, 'salaire_base' => 130000],
            ['intitule' => 'CHARGEE DES RESOOURCES HUMAINES',    'categorie' => 7, 'salaire_base' => 160000],
            ['intitule' => 'CHEF COMPTABLE',                     'categorie' => 8, 'salaire_base' => 350000],
            ['intitule' => 'COMPTABLE',                          'categorie' => 6, 'salaire_base' => 150000],
            ['intitule' => 'CHEF PRODUIT',                       'categorie' => 8, 'salaire_base' => 400000],
            ['intitule' => 'DIRECTEUR PAYS',                     'categorie' => 8, 'salaire_base' => 600000],
            ['intitule' => 'INFORMATICIEN',                      'categorie' => 7, 'salaire_base' => 200000],
            ['intitule' => 'STATISTICIEN',                       'categorie' => 7, 'salaire_base' => 200000],
            ['intitule' => 'TECHNICIENNE DE SURFACE',            'categorie' => 1, 'salaire_base' =>  60000],
            ['intitule' => 'STAGIAIRE DELEGUE MEDICAL',          'categorie' => 1, 'salaire_base' =>  60000],
            ['intitule' => 'STAGIAIRE DELEGUE(E) MEDICAL(E)',    'categorie' => 1, 'salaire_base' =>  60000],
        ];

        foreach ($postesC2P as $p) {
            Poste::firstOrCreate(
                ['company_id' => $c2pId, 'intitule' => $p['intitule']],
                ['categorie' => $p['categorie'], 'salaire_base' => $p['salaire_base'], 'is_active' => true]
            );
        }

        $this->command->info('✅ Postes C2P créés/vérifiés (' . count($postesC2P) . ')');

        // ─────────────────────────────────────────────────────────────────────
        // 5. ÉQUIPES C2P (manquantes — ADMI n'était pas dans le seeder initial)
        // ─────────────────────────────────────────────────────────────────────
        $equipesC2P = [
            ['nom' => 'ADMI',     'laboratoire' => 'ADMI'],
            ['nom' => 'EAGLE',    'laboratoire' => 'BEID'],
            ['nom' => 'STELLAR',  'laboratoire' => 'BEID'],
            ['nom' => 'DYNAMICS', 'laboratoire' => 'BEID'],
            ['nom' => 'CARDIO',   'laboratoire' => 'BEID'],
            ['nom' => 'FAES',     'laboratoire' => 'FAES'],
        ];

        foreach ($equipesC2P as $e) {
            Equipe::firstOrCreate(
                ['company_id' => $c2pId, 'nom' => $e['nom']],
                ['laboratoire' => $e['laboratoire'], 'is_active' => true]
            );
        }

        $this->command->info('✅ Équipes C2P créées/vérifiées');

        // ─────────────────────────────────────────────────────────────────────
        // 6. DIRECTIONS CPF
        // ─────────────────────────────────────────────────────────────────────
        Direction::firstOrCreate(
            ['company_id' => $cpf->id, 'libelle' => 'COMMERCIAL ET MARKETING'],
            ['code' => 'COM', 'is_active' => true]
        );
        Direction::firstOrCreate(
            ['company_id' => $cpf->id, 'libelle' => 'DIRECTION GENERAL'],
            ['code' => 'DG', 'is_active' => true]
        );

        $this->command->info('✅ Directions CPF créées/vérifiées');

        // ─────────────────────────────────────────────────────────────────────
        // 7. POSTES CPF
        // ─────────────────────────────────────────────────────────────────────
        $postesCPF = [
            ['intitule' => 'DELEGUE(E) MEDICAL(E)',           'categorie' => 6, 'salaire_base' => 128907],
            ['intitule' => 'SUPERVISEUR',                     'categorie' => 7, 'salaire_base' => 200000],
            ['intitule' => 'DIRECTEUR VM',                    'categorie' => 8, 'salaire_base' => 500000],
            ['intitule' => 'DIRECTRICE COMMERCIAL',           'categorie' => 8, 'salaire_base' => 500000],
            ['intitule' => 'STAGIAIRE DELEGUE(E) MEDICAL(E)', 'categorie' => 1, 'salaire_base' =>  60000],
        ];

        foreach ($postesCPF as $p) {
            Poste::firstOrCreate(
                ['company_id' => $cpf->id, 'intitule' => $p['intitule']],
                ['categorie' => $p['categorie'], 'salaire_base' => $p['salaire_base'], 'is_active' => true]
            );
        }

        $this->command->info('✅ Postes CPF créés/vérifiés (' . count($postesCPF) . ')');

        // ─────────────────────────────────────────────────────────────────────
        // 8. ÉQUIPE CPF
        // ─────────────────────────────────────────────────────────────────────
        Equipe::firstOrCreate(
            ['company_id' => $cpf->id, 'nom' => 'CPF'],
            ['laboratoire' => 'CPF', 'is_active' => true]
        );

        $this->command->info('✅ Équipe CPF créée/vérifiée');

        // ─────────────────────────────────────────────────────────────────────
        // RÉSUMÉ
        // ─────────────────────────────────────────────────────────────────────
        $this->command->newLine();
        $this->command->info('══════════════════════════════════════════');
        $this->command->info("  SEEDER TERMINÉ");
        $this->command->info("  C2P  id = {$c2pId}  →  utilisez ce company_id pour importer les employés C2P");
        $this->command->info("  CPF  id = {$cpf->id}  →  utilisez ce company_id pour importer les employés CPF");
        $this->command->info('══════════════════════════════════════════');
    }
}

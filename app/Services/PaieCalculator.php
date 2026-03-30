<?php

namespace App\Services;

use App\Models\Contrat;
use App\Models\Employe;
use App\Models\BulletinPaie;

class PaieCalculator
{
    /**
     * Calcule un bulletin de paie complet selon le barème ivoirien.
     */
    public function calculer(Contrat $contrat, int $mois, int $annee, float $deductionAbsence = 0): array
    {
        $salaireBase = (float) $contrat->salaire_base;
        $anciennete = (float) $contrat->anciennete;
        $sursalaire = (float) $contrat->sursalaire;
        $autresPrimes = (float) $contrat->autres_primes;
        $nbPartsIgr = (float) ($contrat->nb_parts_igr ?? $contrat->employe->nb_parts_igr ?? 1.0);
        $indemniteTransport = (float) ($contrat->indemnite_transport ?? 30000);

        // Total brut
        $totalBrut = $salaireBase + $anciennete + $sursalaire + $autresPrimes - $deductionAbsence;

        // --- RETENUES SALARIALES ---

        // 1. CN (Contribution Nationale) - barème progressif
        $cn = $this->calculerCN($totalBrut);

        // 2. IGR/ITS (Impôt sur Traitements et Salaires) - barème progressif
        // Base imposable ITS = Brut - CN
        // Puis on applique le barème par tranche et on divise par le nombre de parts
        $its = $this->calculerITS($totalBrut, $cn, $nbPartsIgr);

        // 3. Retenue CNPS salariale (CR) = 6.3% du brut plafonné à 1 647 315 FCFA/mois
        $plafondCNPS = 1647315;
        $baseCNPS = min($totalBrut, $plafondCNPS);
        $cr = round($baseCNPS * 0.063, 0);

        // Regroupement des retenues comme dans le modèle
        $retenue_its = $cn + $its; // ITS inclut CN dans le système ivoirien
        $retenue_ricf = 0; // RICF (si applicable, souvent 0 pour le privé)
        $retenue_cr = $cr;

        $totalRetenues = $retenue_its + $retenue_ricf + $retenue_cr;

        // Premier net (avant transport)
        $premierNet = $totalBrut - $totalRetenues;

        // Salaire net
        $salaireNet = $premierNet + $indemniteTransport;

        // --- CHARGES PATRONALES ---
        // CNPS patronal:
        // - Prestations familiales: 5.75% (plafond 70 000 FCFA/mois)
        // - Accidents de travail: 2% à 5% selon secteur (on prend 3% par défaut)
        // - Retraite: 7.7% (plafonné à 1 647 315)
        $plafondPF = 70000; // plafond mensuel prestations familiales
        $basePF = min($totalBrut, $plafondPF);
        $prestationsFamiliales = round($basePF * 0.0575, 0);
        $accidentTravail = round($totalBrut * 0.03, 0);
        $retraitePatronale = round($baseCNPS * 0.077, 0);
        $cnpsPatronal = $prestationsFamiliales + $accidentTravail + $retraitePatronale;

        return [
            'employe_id' => $contrat->employe_id,
            'contrat_id' => $contrat->id,
            'company_id' => $contrat->company_id,
            'periode_mois' => $mois,
            'periode_annee' => $annee,
            'salaire_base' => $salaireBase,
            'anciennete' => $anciennete,
            'sursalaire' => $sursalaire,
            'primes' => $autresPrimes,
            'deduction_absence' => $deductionAbsence,
            'total_brut' => $totalBrut,
            'retenue_its' => $retenue_its,
            'retenue_ricf' => $retenue_ricf,
            'retenue_cr' => $retenue_cr,
            'total_retenues' => $totalRetenues,
            'premier_net' => $premierNet,
            'indemnite_transport' => $indemniteTransport,
            'salaire_net' => $salaireNet,
            'cnps_patronal' => $cnpsPatronal,
            'statut' => 'brouillon',
        ];
    }

    /**
     * Contribution Nationale (CN) - barème progressif mensuel CI
     * 0 - 50 000 : 0%
     * 50 001 - 130 000 : 1.5%
     * 130 001 - 200 000 : 5%
     * 200 001+ : 10%
     */
    protected function calculerCN(float $brut): float
    {
        $cn = 0;

        if ($brut > 200000) {
            $cn += ($brut - 200000) * 0.10;
            $cn += (200000 - 130000) * 0.05;
            $cn += (130000 - 50000) * 0.015;
        } elseif ($brut > 130000) {
            $cn += ($brut - 130000) * 0.05;
            $cn += (130000 - 50000) * 0.015;
        } elseif ($brut > 50000) {
            $cn += ($brut - 50000) * 0.015;
        }

        return round($cn, 0);
    }

    /**
     * ITS (Impôt sur Traitements et Salaires) - barème progressif mensuel CI
     * La base imposable = (Brut - CN) * 80% (abattement forfaitaire de 20%)
     * Puis barème annualisé:
     * 0 - 300 000 : 0%
     * 300 001 - 526 000 : 10%
     * 526 001 - 1 056 000 : 15%
     * 1 056 001 - 1 586 000 : 20%
     * 1 586 001 - 2 116 000 : 25%
     * 2 116 001 - 2 646 000 : 30%
     * 2 646 001 - 3 706 000 : 35%
     * 3 706 001+ : 40%
     *
     * L'impôt calculé est divisé par le nombre de parts (quotient familial)
     * puis remultiplié par les parts pour obtenir l'ITS final.
     */
    protected function calculerITS(float $brut, float $cn, float $nbParts): float
    {
        // Abattement de 20% sur (brut - CN)
        $baseImposable = ($brut - $cn) * 0.80;

        // Annualiser pour appliquer le barème
        $baseAnnuelle = $baseImposable * 12;

        // Calcul de l'impôt sur le revenu par part (quotient familial)
        $baseParPart = $baseAnnuelle / max($nbParts, 1);

        $impotParPart = $this->appliquerBaremeITS($baseParPart);

        // Impôt total = impôt par part × nombre de parts
        $impotAnnuel = $impotParPart * $nbParts;

        // Mensualiser
        $itsMensuel = $impotAnnuel / 12;

        return round(max($itsMensuel, 0), 0);
    }

    /**
     * Applique le barème ITS annuel ivoirien sur un montant.
     */
    protected function appliquerBaremeITS(float $montant): float
    {
        $tranches = [
            [300000, 0],
            [526000, 0.10],
            [1056000, 0.15],
            [1586000, 0.20],
            [2116000, 0.25],
            [2646000, 0.30],
            [3706000, 0.35],
            [PHP_FLOAT_MAX, 0.40],
        ];

        $impot = 0;
        $precedent = 0;

        foreach ($tranches as [$plafond, $taux]) {
            if ($montant <= $precedent) {
                break;
            }

            $trancheImposable = min($montant, $plafond) - $precedent;
            $impot += $trancheImposable * $taux;
            $precedent = $plafond;
        }

        return $impot;
    }

    /**
     * Génère et enregistre un bulletin de paie.
     */
    public function genererBulletin(Contrat $contrat, int $mois, int $annee, float $deductionAbsence = 0): BulletinPaie
    {
        $data = $this->calculer($contrat, $mois, $annee, $deductionAbsence);

        return BulletinPaie::create($data);
    }
}

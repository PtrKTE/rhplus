<?php
namespace App\Imports;

use App\Enums\Genre;
use App\Enums\StatutEmploye;
use App\Models\Direction;
use App\Models\Employe;
use App\Models\Poste;
use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class EmployesImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private int $companyId;

    public function __construct(int $companyId)
    {
        $this->companyId = $companyId;
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $nom     = trim($row['nom'] ?? '');
            $prenoms = trim($row['prenoms'] ?? '');

            if (! $nom || ! $prenoms) {
                continue;
            }

            // Resolve FK IDs from labels
            $posteId     = $this->resolvePoste($row['poste'] ?? null);
            $directionId = $this->resolveDirection($row['direction'] ?? null);
            $serviceId   = $this->resolveService($row['service'] ?? null);

            // Determine genre
            $genreRaw = Str::upper(trim($row['genre'] ?? 'M'));
            $genre    = in_array($genreRaw, ['F', 'FEMININ', 'FÉMININ']) ? Genre::F : Genre::M;

            // Parse date
            $dateEmbauche = null;
            if (! empty($row['date_embauche'])) {
                try {
                    $dateEmbauche = \Carbon\Carbon::parse($row['date_embauche'])->toDateString();
                } catch (\Exception) {}
            }

            Employe::updateOrCreate(
                [
                    'company_id' => $this->companyId,
                    'matricule'  => trim($row['matricule'] ?? ''),
                ],
                [
                    'nom'            => $nom,
                    'prenoms'        => $prenoms,
                    'genre'          => $genre,
                    'date_embauche'  => $dateEmbauche,
                    'date_naissance' => $this->parseDate($row['date_naissance'] ?? null),
                    'telephone'      => trim($row['telephone'] ?? ''),
                    'email_pro'      => trim($row['email_pro'] ?? ''),
                    'email_perso'    => trim($row['email_perso'] ?? ''),
                    'adresse'        => trim($row['adresse'] ?? ''),
                    'situation_familiale' => trim($row['situation_familiale'] ?? ''),
                    'nb_enfants'     => (int) ($row['nb_enfants'] ?? 0),
                    'nb_parts_igr'   => (float) ($row['nb_parts_igr'] ?? 1.0),
                    'cni_numero'     => trim($row['cni_numero'] ?? '') ?: null,
                    'num_cnps'       => trim($row['num_cnps'] ?? '') ?: null,
                    'banque_nom'     => trim($row['banque_nom'] ?? '') ?: null,
                    'banque_compte'  => trim($row['banque_compte'] ?? '') ?: null,
                    'site_travail'            => trim($row['site_travail'] ?? ''),
                    'laboratoire'             => trim($row['laboratoire'] ?? ''),
                    'qualification'           => trim($row['qualification'] ?? '') ?: null,
                    'categorie_professionnelle' => trim($row['categorie_professionnelle'] ?? '') ?: null,
                    'lieu_naissance'          => trim($row['lieu_naissance'] ?? ''),
                    'nationalite'             => trim($row['nationalite'] ?? '') ?: 'Ivoirienne',
                    'telephone2'              => trim($row['telephone2'] ?? ''),
                    'cni_date'                => $this->parseDate($row['cni_date'] ?? null),
                    'banque_code'             => trim($row['banque_code'] ?? ''),
                    'banque_guichet'          => trim($row['banque_guichet'] ?? ''),
                    'banque_cle'              => trim($row['banque_cle'] ?? ''),
                    'contact_urgence_nom'     => trim($row['contact_urgence_nom'] ?? ''),
                    'contact_urgence_tel'     => trim($row['contact_urgence_tel'] ?? ''),
                    'contact_urgence_lien'    => trim($row['contact_urgence_lien'] ?? ''),
                    'num_cmu'                 => trim($row['num_cmu'] ?? ''),
                    'nb_personnes_cmu'        => isset($row['nb_personnes_cmu']) && $row['nb_personnes_cmu'] !== '' ? (int) $row['nb_personnes_cmu'] : null,
                    'couverture_maladie'      => trim($row['couverture_maladie'] ?? ''),
                    'poste_id'       => $posteId,
                    'direction_id'   => $directionId,
                    'service_id'     => $serviceId,
                    'statut'         => StatutEmploye::ACTIF,
                ]
            );
        }
    }

    private function resolvePoste(?string $libelle): ?int
    {
        if (! $libelle) return null;
        return Poste::where('company_id', $this->companyId)
            ->where('intitule', 'like', "%{$libelle}%")
            ->value('id');
    }

    private function resolveDirection(?string $libelle): ?int
    {
        if (! $libelle) return null;
        return Direction::where('company_id', $this->companyId)
            ->where(function ($q) use ($libelle) {
                $q->where('libelle', 'like', "%{$libelle}%")
                  ->orWhere('code', $libelle);
            })
            ->value('id');
    }

    private function resolveService(?string $libelle): ?int
    {
        if (! $libelle) return null;
        return Service::where('company_id', $this->companyId)
            ->where('libelle', 'like', "%{$libelle}%")
            ->value('id');
    }

    private function parseDate(?string $value): ?string
    {
        if (! $value) return null;
        try {
            return \Carbon\Carbon::parse($value)->toDateString();
        } catch (\Exception) {
            return null;
        }
    }
}

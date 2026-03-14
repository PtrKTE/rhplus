<?php
namespace App\Models;

use App\Enums\StatutContrat;
use App\Enums\TypeContrat;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contrat extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'employe_id', 'partner_id', 'numero_contrat', 'type_contrat',
        'statut', 'date_debut', 'date_fin', 'signe_le', 'poste_occupe',
        'lieu_travail', 'superviseur_id', 'salaire_base', 'anciennete',
        'sursalaire', 'autres_primes', 'total_brut', 'retenue_its',
        'retenue_ricf', 'retenue_cr', 'total_retenues', 'premier_net',
        'indemnite_transport', 'salaire_net', 'objectif_mensuel',
        'indemnite_stage', 'nb_parts_igr', 'num_renouvellement',
        'clause_particuliere',
    ];

    protected $casts = [
        'type_contrat' => TypeContrat::class,
        'statut' => StatutContrat::class,
        'date_debut' => 'date',
        'date_fin' => 'date',
        'signe_le' => 'date',
        'salaire_base' => 'decimal:2',
        'anciennete' => 'decimal:2',
        'sursalaire' => 'decimal:2',
        'autres_primes' => 'decimal:2',
        'total_brut' => 'decimal:2',
        'retenue_its' => 'decimal:2',
        'retenue_ricf' => 'decimal:2',
        'retenue_cr' => 'decimal:2',
        'total_retenues' => 'decimal:2',
        'premier_net' => 'decimal:2',
        'indemnite_transport' => 'decimal:2',
        'salaire_net' => 'decimal:2',
        'objectif_mensuel' => 'decimal:2',
        'indemnite_stage' => 'decimal:2',
        'nb_parts_igr' => 'decimal:1',
        'num_renouvellement' => 'integer',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partner_id');
    }

    public function superviseur(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'superviseur_id');
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(AlerteContrat::class);
    }

    public function bulletinsPaie(): HasMany
    {
        return $this->hasMany(BulletinPaie::class);
    }
}

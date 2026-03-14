<?php
namespace App\Models;

use App\Enums\StatutBulletin;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BulletinPaie extends Model
{
    use BelongsToCompany;

    protected $table = 'bulletins_paie';

    protected $fillable = [
        'company_id', 'employe_id', 'contrat_id', 'periode_mois', 'periode_annee',
        'salaire_base', 'anciennete', 'sursalaire', 'autres_primes', 'total_brut',
        'retenue_its', 'retenue_ricf', 'retenue_cr', 'total_retenues',
        'premier_net', 'indemnite_transport', 'salaire_net', 'statut',
        'valide_par', 'valide_le',
    ];

    protected $casts = [
        'statut' => StatutBulletin::class,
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
        'valide_le' => 'datetime',
        'periode_mois' => 'integer',
        'periode_annee' => 'integer',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function contrat(): BelongsTo
    {
        return $this->belongsTo(Contrat::class);
    }
}

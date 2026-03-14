<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjectifCommercial extends Model
{
    use BelongsToCompany;

    protected $table = 'objectifs_commerciaux';

    protected $fillable = [
        'company_id', 'employe_id', 'periode', 'mois', 'annee', 'produit', 'zone',
        'objectif_fcfa', 'realise_fcfa', 'taux_realisation', 'alerte_faute',
    ];

    protected $casts = [
        'objectif_fcfa' => 'decimal:2',
        'realise_fcfa' => 'decimal:2',
        'taux_realisation' => 'decimal:2',
        'alerte_faute' => 'boolean',
        'mois' => 'integer',
        'annee' => 'integer',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}

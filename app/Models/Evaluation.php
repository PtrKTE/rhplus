<?php

namespace App\Models;

use App\Enums\StatutEvaluation;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'employe_id',
        'evaluateur_id',
        'periode',
        'date_evaluation',
        'note_globale',
        'objectifs_atteints',
        'competences_techniques',
        'competences_comportementales',
        'ponctualite',
        'commentaire_evaluateur',
        'commentaire_employe',
        'statut',
    ];

    protected $casts = [
        'statut'                        => StatutEvaluation::class,
        'date_evaluation'               => 'date',
        'note_globale'                  => 'decimal:2',
        'objectifs_atteints'            => 'integer',
        'competences_techniques'        => 'integer',
        'competences_comportementales'  => 'integer',
        'ponctualite'                   => 'integer',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function evaluateur(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'evaluateur_id');
    }
}

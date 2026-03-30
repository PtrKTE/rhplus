<?php

namespace App\Models;

use App\Enums\StatutFormation;
use App\Enums\TypeFormation;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formation extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'titre',
        'description',
        'type',
        'organisme',
        'date_debut',
        'date_fin',
        'lieu',
        'cout',
        'nb_places',
        'statut',
    ];

    protected $casts = [
        'type'       => TypeFormation::class,
        'statut'     => StatutFormation::class,
        'date_debut' => 'date',
        'date_fin'   => 'date',
        'cout'       => 'decimal:2',
        'nb_places'  => 'integer',
    ];

    public function employes(): BelongsToMany
    {
        return $this->belongsToMany(Employe::class, 'formation_employe')
            ->using(FormationEmploye::class)
            ->withPivot(['statut_participation', 'note', 'certificat_path'])
            ->withTimestamps();
    }

    public function participants(): HasMany
    {
        return $this->hasMany(FormationEmploye::class);
    }
}

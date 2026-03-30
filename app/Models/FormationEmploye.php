<?php

namespace App\Models;

use App\Enums\StatutParticipation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class FormationEmploye extends Pivot
{
    protected $table = 'formation_employe';

    public $incrementing = true;

    protected $fillable = [
        'company_id',
        'formation_id',
        'employe_id',
        'statut_participation',
        'note',
        'certificat_path',
    ];

    protected $casts = [
        'statut_participation' => StatutParticipation::class,
        'note'                 => 'decimal:2',
    ];

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}

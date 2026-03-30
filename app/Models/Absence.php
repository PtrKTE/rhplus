<?php
namespace App\Models;

use App\Enums\StatutAbsence;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absence extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'employe_id', 'type_absence_id', 'date_debut', 'date_fin',
        'nb_jours', 'motif', 'justificatif_path', 'statut', 'created_by',
        'valide_manager_id', 'valide_manager_le',
        'valide_rh_id', 'valide_rh_le',
        'commentaire_refus',
    ];

    protected $casts = [
        'statut'            => StatutAbsence::class,
        'date_debut'        => 'date',
        'date_fin'          => 'date',
        'nb_jours'          => 'decimal:1',
        'valide_manager_le' => 'datetime',
        'valide_rh_le'      => 'datetime',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function typeAbsence(): BelongsTo
    {
        return $this->belongsTo(TypeAbsence::class, 'type_absence_id');
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'created_by');
    }
}

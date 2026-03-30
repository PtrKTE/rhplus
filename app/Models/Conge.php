<?php
namespace App\Models;

use App\Enums\StatutConge;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Conge extends Model
{
    use BelongsToCompany, LogsActivity;

    protected $fillable = [
        'company_id', 'employe_id', 'date_debut', 'date_fin', 'nb_jours', 'motif',
        'statut', 'valide_manager_id', 'valide_manager_le', 'valide_rh_id',
        'valide_rh_le', 'commentaire_refus',
    ];

    protected $casts = [
        'statut' => StatutConge::class,
        'date_debut' => 'date',
        'date_fin' => 'date',
        'nb_jours' => 'decimal:1',
        'valide_manager_le' => 'datetime',
        'valide_rh_le' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['statut'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => 'Congé créé',
                'updated' => 'Congé modifié',
                'deleted' => 'Congé supprimé',
                default   => $eventName,
            });
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function valideParManager(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'valide_manager_id');
    }

    public function valideParRH(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'valide_rh_id');
    }
}

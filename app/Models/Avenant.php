<?php

namespace App\Models;

use App\Enums\StatutAvenant;
use App\Enums\TypeAvenant;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Avenant extends Model
{
    use BelongsToCompany, LogsActivity;

    protected $fillable = [
        'company_id',
        'contrat_id',
        'employe_id',
        'numero_avenant',
        'type_avenant',
        'date_effet',
        'nouveau_poste_id',
        'nouveau_salaire_base',
        'nouvelle_date_fin',
        'motif',
        'statut',
        'valide_par',
        'valide_le',
        'document_path',
    ];

    protected $casts = [
        'type_avenant'         => TypeAvenant::class,
        'statut'               => StatutAvenant::class,
        'date_effet'           => 'date',
        'nouvelle_date_fin'    => 'date',
        'valide_le'            => 'datetime',
        'nouveau_salaire_base' => 'decimal:2',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function contrat(): BelongsTo
    {
        return $this->belongsTo(Contrat::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function nouveauPoste(): BelongsTo
    {
        return $this->belongsTo(Poste::class, 'nouveau_poste_id');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'valide_par');
    }

    // ── Activity log ─────────────────────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['statut', 'type_avenant', 'date_effet', 'nouveau_poste_id', 'nouveau_salaire_base'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => 'Avenant créé',
                'updated' => 'Avenant modifié',
                'deleted' => 'Avenant supprimé',
                default   => $eventName,
            });
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Génère le prochain numéro d'avenant : AVN-{YYYY}-{company_id}-{id:05d}
     */
    public static function genererNumero(int $companyId, int $id): string
    {
        return sprintf('AVN-%s-%d-%05d', now()->format('Y'), $companyId, $id);
    }
}

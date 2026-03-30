<?php
namespace App\Models;

use App\Enums\Genre;
use App\Enums\StatutEmploye;
use App\Models\Concerns\BelongsToCompany;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Employe extends Model
{
    use BelongsToCompany, SoftDeletes, LogsActivity;

    protected $fillable = [
        'company_id', 'matricule', 'nom', 'prenoms', 'genre',
        'date_naissance', 'lieu_naissance', 'nationalite',
        'situation_familiale', 'nb_enfants', 'nb_parts_igr',
        'cni_numero', 'cni_date', 'num_cnps', 'num_cmu',
        'nb_personnes_cmu', 'couverture_maladie',
        'telephone', 'telephone2', 'email_perso', 'email_pro',
        'adresse', 'filiation_pere', 'filiation_mere',
        'contact_urgence_nom', 'contact_urgence_lien', 'contact_urgence_tel',
        'banque_code', 'banque_guichet', 'banque_compte', 'banque_cle', 'banque_nom',
        'poste_id', 'direction_id', 'service_id', 'equipe_id', 'superviseur_id',
        'site_travail', 'qualification', 'categorie_professionnelle', 'laboratoire',
        'statut', 'date_embauche', 'date_sortie',
        'motif_sortie', 'solde_tout_compte', 'photo_path',
    ];

    protected $casts = [
        'statut' => StatutEmploye::class,
        'genre' => Genre::class,
        'date_naissance' => 'date',
        'cni_date' => 'date',
        'date_embauche' => 'date',
        'date_sortie' => 'date',
        'solde_tout_compte' => 'decimal:2',
        'nb_enfants' => 'integer',
        'nb_parts_igr' => 'decimal:1',
        'nb_personnes_cmu' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nom', 'prenoms', 'statut', 'poste_id', 'direction_id', 'salaire_base'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => 'Employé créé',
                'updated' => 'Employé modifié',
                'deleted' => 'Employé supprimé',
                default   => $eventName,
            });
    }

    public function poste(): BelongsTo
    {
        return $this->belongsTo(Poste::class);
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function equipe(): BelongsTo
    {
        return $this->belongsTo(Equipe::class);
    }

    public function superviseur(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'superviseur_id');
    }

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class);
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class);
    }

    public function conges(): HasMany
    {
        return $this->hasMany(Conge::class);
    }

    public function soldesConge(): HasMany
    {
        return $this->hasMany(SoldeConge::class);
    }

    public function objectifsCommerciaux(): HasMany
    {
        return $this->hasMany(ObjectifCommercial::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function bulletinsPaie(): HasMany
    {
        return $this->hasMany(BulletinPaie::class);
    }

    public function formations(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Formation::class, 'formation_employe')
            ->using(FormationEmploye::class)
            ->withPivot(['statut_participation', 'note', 'certificat_path'])
            ->withTimestamps();
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function evaluationsEffectuees(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'evaluateur_id');
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenoms . ' ' . $this->nom;
    }

    public function getAncienneteAnsAttribute(): int
    {
        return $this->date_embauche
            ? Carbon::parse($this->date_embauche)->diffInYears(now())
            : 0;
    }
}

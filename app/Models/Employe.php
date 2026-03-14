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

class Employe extends Model
{
    use BelongsToCompany, SoftDeletes;

    protected $fillable = [
        'company_id', 'matricule', 'nom', 'prenoms', 'genre', 'date_naissance',
        'lieu_naissance', 'nationalite', 'situation_matrimoniale', 'nb_enfants',
        'nb_parts_igr', 'num_cnps', 'num_cni', 'cni_date', 'telephone', 'email',
        'adresse', 'contact_urgence_nom', 'contact_urgence_tel', 'photo_path',
        'poste_id', 'direction_id', 'service_id', 'equipe_id', 'superviseur_id',
        'statut', 'date_embauche', 'date_sortie', 'motif_sortie',
        'solde_tout_compte',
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
    ];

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

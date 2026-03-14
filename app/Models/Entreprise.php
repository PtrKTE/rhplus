<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entreprise extends Model
{
    protected $fillable = [
        'raison_sociale', 'sigle', 'forme_juridique', 'capital_social', 'rccm',
        'num_contribuable', 'siege_social', 'adresse_postale', 'telephone', 'email',
        'representant_legal', 'qualite_representant', 'convention_collective',
        'secteur_activite', 'logo_path', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function partenaires(): HasMany { return $this->hasMany(Partenaire::class, 'company_id'); }
    public function directions(): HasMany { return $this->hasMany(Direction::class, 'company_id'); }
    public function services(): HasMany { return $this->hasMany(Service::class, 'company_id'); }
    public function equipes(): HasMany { return $this->hasMany(Equipe::class, 'company_id'); }
    public function postes(): HasMany { return $this->hasMany(Poste::class, 'company_id'); }
    public function employes(): HasMany { return $this->hasMany(Employe::class, 'company_id'); }
    public function utilisateurs(): HasMany { return $this->hasMany(Utilisateur::class, 'company_id'); }
}

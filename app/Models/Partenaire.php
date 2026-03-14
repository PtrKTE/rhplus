<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partenaire extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'raison_sociale', 'pays', 'adresse', 'telephone', 'email',
        'date_debut_contrat', 'date_fin_contrat', 'perimetre', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'date_debut_contrat' => 'date',
        'date_fin_contrat' => 'date',
    ];

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class, 'partner_id');
    }
}

<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poste extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'intitule', 'categorie', 'niveau', 'salaire_base', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'salaire_base' => 'decimal:2',
    ];

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class);
    }
}

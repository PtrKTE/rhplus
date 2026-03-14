<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipe extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'nom', 'superviseur_id', 'laboratoire', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function superviseur(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'superviseur_id');
    }

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class);
    }
}

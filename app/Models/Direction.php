<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Direction extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id', 'code', 'libelle', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class, 'direction_id');
    }
}

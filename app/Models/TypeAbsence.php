<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeAbsence extends Model
{
    use BelongsToCompany;

    protected $table = 'types_absence';

    protected $fillable = [
        'company_id', 'code', 'libelle', 'est_remunere', 'justificatif_requis', 'is_active',
    ];

    protected $casts = [
        'est_remunere' => 'boolean',
        'justificatif_requis' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class, 'type_absence_id');
    }
}

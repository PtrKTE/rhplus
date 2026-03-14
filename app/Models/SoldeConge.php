<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoldeConge extends Model
{
    use BelongsToCompany;

    protected $table = 'soldes_conges';

    public $timestamps = false;

    const CREATED_AT = null;
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'company_id', 'employe_id', 'annee', 'jours_acquis', 'jours_pris', 'solde',
    ];

    protected $casts = [
        'jours_acquis' => 'decimal:1',
        'jours_pris' => 'decimal:1',
        'solde' => 'decimal:1',
        'annee' => 'integer',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}

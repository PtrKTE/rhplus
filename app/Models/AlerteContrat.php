<?php
namespace App\Models;

use App\Enums\TypeAlerte;
use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlerteContrat extends Model
{
    use BelongsToCompany;

    protected $table = 'alertes_contrat';

    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'company_id', 'contrat_id', 'type_alerte', 'envoyee_le', 'is_traitee',
    ];

    protected $casts = [
        'type_alerte' => TypeAlerte::class,
        'envoyee_le' => 'datetime',
        'is_traitee' => 'boolean',
    ];

    public function contrat(): BelongsTo
    {
        return $this->belongsTo(Contrat::class);
    }
}

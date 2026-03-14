<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use BelongsToCompany;

    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'company_id', 'employe_id', 'type_doc', 'nom_fichier', 'path', 'taille_ko',
        'version', 'uploaded_by',
    ];

    protected $casts = [
        'taille_ko' => 'integer',
        'version' => 'integer',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function uploadePar(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'uploaded_by');
    }
}

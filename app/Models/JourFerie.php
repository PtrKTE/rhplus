<?php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class JourFerie extends Model
{
    use BelongsToCompany;

    protected $table = 'jours_feries';

    protected $fillable = [
        'company_id', 'date', 'libelle', 'recurrent',
    ];

    protected $casts = [
        'date' => 'date',
        'recurrent' => 'boolean',
    ];
}

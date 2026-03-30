<?php
namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Utilisateur extends Authenticatable implements FilamentUser
{
    use Notifiable, HasRoles, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['is_active', 'name', 'email'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => 'Utilisateur créé',
                'updated' => 'Utilisateur modifié',
                'deleted' => 'Utilisateur supprimé',
                default   => $eventName,
            });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active;
    }

    protected $table = 'utilisateurs';

    protected $fillable = [
        'company_id', 'employe_id', 'name', 'email', 'password', 'is_active', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class, 'company_id');
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}

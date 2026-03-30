<?php

namespace App\Policies;

use App\Models\Conge;
use App\Models\Utilisateur;

class CongePolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'assistante_rh', 'superviseur', 'direction']);
    }

    public function view(Utilisateur $user, Conge $conge): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'assistante_rh', 'direction'])
            || ($user->hasRole('superviseur') && $conge->employe?->superviseur_id === $user->employe_id);
    }

    public function create(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'assistante_rh', 'employe']);
    }

    public function update(Utilisateur $user, Conge $conge): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'superviseur']);
    }

    public function delete(Utilisateur $user, Conge $conge): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh']);
    }
}

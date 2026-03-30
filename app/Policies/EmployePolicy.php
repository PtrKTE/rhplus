<?php

namespace App\Policies;

use App\Models\Employe;
use App\Models\Utilisateur;

class EmployePolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'assistante_rh', 'superviseur', 'direction', 'comptable']);
    }

    public function view(Utilisateur $user, Employe $employe): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'assistante_rh', 'direction', 'comptable'])
            || ($user->hasRole('superviseur') && $employe->superviseur_id === $user->employe_id);
    }

    public function create(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh']);
    }

    public function update(Utilisateur $user, Employe $employe): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh']);
    }

    public function delete(Utilisateur $user, Employe $employe): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise']);
    }
}

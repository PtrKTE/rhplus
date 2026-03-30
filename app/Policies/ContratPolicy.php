<?php

namespace App\Policies;

use App\Models\Contrat;
use App\Models\Utilisateur;

class ContratPolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'assistante_rh', 'comptable', 'direction']);
    }

    public function view(Utilisateur $user, Contrat $contrat): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'assistante_rh', 'comptable', 'direction']);
    }

    public function create(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh']);
    }

    public function update(Utilisateur $user, Contrat $contrat): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh']);
    }

    public function delete(Utilisateur $user, Contrat $contrat): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise']);
    }
}

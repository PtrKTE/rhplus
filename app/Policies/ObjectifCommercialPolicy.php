<?php

namespace App\Policies;

use App\Models\ObjectifCommercial;
use App\Models\Utilisateur;

class ObjectifCommercialPolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'direction', 'superviseur', 'comptable']);
    }

    public function create(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'direction']);
    }

    public function update(Utilisateur $user, ObjectifCommercial $objectif): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'direction']);
    }

    public function delete(Utilisateur $user, ObjectifCommercial $objectif): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise']);
    }
}

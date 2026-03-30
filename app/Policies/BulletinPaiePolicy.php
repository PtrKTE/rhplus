<?php

namespace App\Policies;

use App\Models\BulletinPaie;
use App\Models\Utilisateur;

class BulletinPaiePolicy
{
    public function viewAny(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'comptable', 'direction']);
    }

    public function view(Utilisateur $user, BulletinPaie $bulletin): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'comptable', 'direction'])
            || $bulletin->employe_id === $user->employe_id;
    }

    public function create(Utilisateur $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'comptable']);
    }

    public function update(Utilisateur $user, BulletinPaie $bulletin): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise', 'rh', 'comptable']);
    }

    public function delete(Utilisateur $user, BulletinPaie $bulletin): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_entreprise']);
    }
}

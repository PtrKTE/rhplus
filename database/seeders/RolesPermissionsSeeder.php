<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Entreprise;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $company = Entreprise::first();

        // Set the team for Spatie
        setPermissionsTeamId($company->id);

        $roles = [
            'super_admin',
            'admin_entreprise',
            'rh',
            'assistante_rh',
            'superviseur',
            'comptable',
            'direction',
            'employe',
        ];

        foreach ($roles as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }
    }
}

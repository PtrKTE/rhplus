<?php

namespace Database\Seeders;

use App\Models\Entreprise;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateursSeeder extends Seeder
{
    public function run(): void
    {
        $company = Entreprise::first();
        setPermissionsTeamId($company->id);

        $admin = Utilisateur::create([
            'company_id' => $company->id,
            'name' => 'Administrateur',
            'email' => 'admin@rhplus.ci',
            'password' => Hash::make('Admin@2025!'),
            'is_active' => true,
        ]);
        $admin->assignRole('super_admin');

        $rh = Utilisateur::create([
            'company_id' => $company->id,
            'name' => 'Responsable RH',
            'email' => 'rh@rhplus.ci',
            'password' => Hash::make('Rh@2025!'),
            'is_active' => true,
        ]);
        $rh->assignRole('rh');

        $direction = Utilisateur::create([
            'company_id' => $company->id,
            'name' => 'Direction',
            'email' => 'direction@rhplus.ci',
            'password' => Hash::make('Dir@2025!'),
            'is_active' => true,
        ]);
        $direction->assignRole('direction');
    }
}

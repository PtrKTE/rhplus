<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EntrepriseSeeder::class,
            PartenairesSeeder::class,
            DirectionSeeder::class,
            PostesSeeder::class,
            EquipesSeeder::class,
            TypesAbsenceSeeder::class,
            JoursFeriesSeeder::class,
            RolesPermissionsSeeder::class,
            UtilisateursSeeder::class,
        ]);
    }
}

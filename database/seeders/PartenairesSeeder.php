<?php

namespace Database\Seeders;

use App\Models\Partenaire;
use Illuminate\Database\Seeder;

class PartenairesSeeder extends Seeder
{
    public function run(): void
    {
        Partenaire::create([
            'raison_sociale' => 'BEID HEALTHCARE PVT LTD',
            'pays' => 'Inde',
            'is_active' => true,
            'company_id' => 1,
        ]);
    }
}

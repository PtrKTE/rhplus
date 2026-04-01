<?php

namespace App\Livewire;

use App\Models\Entreprise;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CompanySwitcher extends Component
{
    public function render()
    {
        $user = auth()->user();

        if (! $user) {
            return '<div></div>';
        }

        // Vérification directe en base, indépendante du cache Spatie et du team actif en session
        $isSuperAdmin = DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $user->id)
            ->where('model_has_roles.model_type', get_class($user))
            ->where('model_has_roles.team_id', $user->company_id)
            ->where('roles.name', 'super_admin')
            ->exists();

        if (! $isSuperAdmin) {
            return '<div></div>';
        }

        $companies       = Entreprise::where('is_active', true)->orderBy('sigle')->get();
        $activeCompanyId = session('company_id');

        return view('livewire.company-switcher', compact('companies', 'activeCompanyId'));
    }
}

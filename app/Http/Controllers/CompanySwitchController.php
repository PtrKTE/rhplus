<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;

class CompanySwitchController extends Controller
{
    public function __invoke(Request $request, int $id)
    {
        $user = auth()->user();
        abort_unless($user, 403);

        // Vérifier le rôle sur la company d'origine de l'utilisateur
        setPermissionsTeamId($user->company_id);
        abort_unless($user->hasRole('super_admin'), 403);

        $entreprise = Entreprise::findOrFail($id);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        session([
            'company_id'       => $entreprise->id,
            'company_switched' => true,
        ]);

        setPermissionsTeamId($entreprise->id);

        return redirect(filament()->getUrl());
    }
}

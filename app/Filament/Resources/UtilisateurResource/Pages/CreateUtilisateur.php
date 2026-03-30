<?php

namespace App\Filament\Resources\UtilisateurResource\Pages;

use App\Filament\Resources\UtilisateurResource;
use Filament\Resources\Pages\CreateRecord;
use Spatie\Permission\Models\Role;

class CreateUtilisateur extends CreateRecord
{
    protected static string $resource = UtilisateurResource::class;

    /**
     * Après création, synchroniser les rôles avec setPermissionsTeamId
     * pour respecter le mode Teams de Spatie (team_id = company_id).
     */
    protected function afterCreate(): void
    {
        $record    = $this->getRecord();
        $companyId = $record->company_id ?? session('company_id', 1);
        $roleIds   = $this->form->getState()['roles'] ?? [];

        setPermissionsTeamId($companyId);

        $roleNames = empty($roleIds)
            ? []
            : Role::whereIn('id', $roleIds)->pluck('name')->toArray();

        $record->syncRoles($roleNames);
    }
}

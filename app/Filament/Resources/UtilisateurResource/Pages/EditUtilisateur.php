<?php

namespace App\Filament\Resources\UtilisateurResource\Pages;

use App\Filament\Resources\UtilisateurResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Spatie\Permission\Models\Role;

class EditUtilisateur extends EditRecord
{
    protected static string $resource = UtilisateurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Après sauvegarde du modèle, synchroniser les rôles avec setPermissionsTeamId
     * pour respecter le mode Teams de Spatie (team_id = company_id).
     */
    protected function afterSave(): void
    {
        $this->syncRolesWithTeam();
    }

    private function syncRolesWithTeam(): void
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

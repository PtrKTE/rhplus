<?php

namespace App\Filament\Resources\AvenantResource\Pages;

use App\Filament\Resources\AvenantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAvenant extends CreateRecord
{
    protected static string $resource = AvenantResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // company_id injected by BelongsToCompany
        return $data;
    }

    protected function afterCreate(): void
    {
        // Génère le numéro d'avenant après insertion
        $avenant = $this->record;
        if (empty($avenant->numero_avenant)) {
            $numero = \App\Models\Avenant::genererNumero($avenant->company_id, $avenant->id);
            $avenant->updateQuietly(['numero_avenant' => $numero]);
        }
    }
}

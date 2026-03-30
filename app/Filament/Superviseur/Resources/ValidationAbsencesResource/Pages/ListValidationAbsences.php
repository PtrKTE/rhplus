<?php

namespace App\Filament\Superviseur\Resources\ValidationAbsencesResource\Pages;

use App\Filament\Superviseur\Resources\ValidationAbsencesResource;
use Filament\Resources\Pages\ListRecords;

class ListValidationAbsences extends ListRecords
{
    protected static string $resource = ValidationAbsencesResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

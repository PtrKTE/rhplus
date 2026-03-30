<?php

namespace App\Filament\Espace\Resources\MesAbsencesResource\Pages;

use App\Filament\Espace\Resources\MesAbsencesResource;
use Filament\Resources\Pages\ListRecords;

class ListMesAbsences extends ListRecords
{
    protected static string $resource = MesAbsencesResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

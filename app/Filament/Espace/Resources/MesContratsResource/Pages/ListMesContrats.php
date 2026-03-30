<?php

namespace App\Filament\Espace\Resources\MesContratsResource\Pages;

use App\Filament\Espace\Resources\MesContratsResource;
use Filament\Resources\Pages\ListRecords;

class ListMesContrats extends ListRecords
{
    protected static string $resource = MesContratsResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

<?php

namespace App\Filament\Resources\TypeAbsenceResource\Pages;

use App\Filament\Resources\TypeAbsenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTypesAbsence extends ListRecords
{
    protected static string $resource = TypeAbsenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

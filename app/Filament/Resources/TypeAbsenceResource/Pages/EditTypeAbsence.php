<?php

namespace App\Filament\Resources\TypeAbsenceResource\Pages;

use App\Filament\Resources\TypeAbsenceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTypeAbsence extends EditRecord
{
    protected static string $resource = TypeAbsenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\ObjectifCommercialResource\Pages;

use App\Filament\Resources\ObjectifCommercialResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditObjectifCommercial extends EditRecord
{
    protected static string $resource = ObjectifCommercialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

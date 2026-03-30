<?php

namespace App\Filament\Resources\ObjectifCommercialResource\Pages;

use App\Filament\Resources\ObjectifCommercialResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListObjectifsCommerciaux extends ListRecords
{
    protected static string $resource = ObjectifCommercialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

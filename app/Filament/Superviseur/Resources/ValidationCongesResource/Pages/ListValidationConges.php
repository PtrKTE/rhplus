<?php
namespace App\Filament\Superviseur\Resources\ValidationCongesResource\Pages;

use App\Filament\Superviseur\Resources\ValidationCongesResource;
use Filament\Resources\Pages\ListRecords;

class ListValidationConges extends ListRecords
{
    protected static string $resource = ValidationCongesResource::class;

    protected function getHeaderActions(): array { return []; }
}

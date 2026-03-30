<?php
namespace App\Filament\Espace\Resources\MesCongesResource\Pages;
use App\Filament\Espace\Resources\MesCongesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListMesConges extends ListRecords {
    protected static string $resource = MesCongesResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()->label('Nouvelle demande')]; }
}

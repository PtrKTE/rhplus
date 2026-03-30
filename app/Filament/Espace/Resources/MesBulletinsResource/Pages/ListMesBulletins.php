<?php
namespace App\Filament\Espace\Resources\MesBulletinsResource\Pages;
use App\Filament\Espace\Resources\MesBulletinsResource;
use Filament\Resources\Pages\ListRecords;
class ListMesBulletins extends ListRecords {
    protected static string $resource = MesBulletinsResource::class;
    protected function getHeaderActions(): array { return []; }
}

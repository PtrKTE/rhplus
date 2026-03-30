<?php

namespace App\Filament\Resources\BulletinPaieResource\Pages;

use App\Filament\Resources\BulletinPaieResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBulletinPaie extends EditRecord
{
    protected static string $resource = BulletinPaieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

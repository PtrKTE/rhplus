<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatutAvenant: string implements HasLabel, HasColor
{
    case BROUILLON = 'brouillon';
    case VALIDE    = 'valide';
    case ANNULE    = 'annule';

    public function getLabel(): string
    {
        return match($this) {
            self::BROUILLON => 'Brouillon',
            self::VALIDE    => 'Validé',
            self::ANNULE    => 'Annulé',
        };
    }

    public function getColor(): string|array|null
    {
        return match($this) {
            self::BROUILLON => 'gray',
            self::VALIDE    => 'success',
            self::ANNULE    => 'danger',
        };
    }
}

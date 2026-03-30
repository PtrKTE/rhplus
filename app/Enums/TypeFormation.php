<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TypeFormation: string implements HasLabel, HasColor
{
    case INTERNE  = 'interne';
    case EXTERNE  = 'externe';
    case ELEARNING = 'elearning';

    public function getLabel(): string
    {
        return match ($this) {
            self::INTERNE   => 'Interne',
            self::EXTERNE   => 'Externe',
            self::ELEARNING => 'E-learning',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::INTERNE   => 'info',
            self::EXTERNE   => 'warning',
            self::ELEARNING => 'success',
        };
    }
}

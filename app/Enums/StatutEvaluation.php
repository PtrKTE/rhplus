<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatutEvaluation: string implements HasLabel, HasColor
{
    case BROUILLON = 'brouillon';
    case SOUMIS    = 'soumis';
    case VALIDE    = 'valide';

    public function getLabel(): string
    {
        return match ($this) {
            self::BROUILLON => 'Brouillon',
            self::SOUMIS    => 'Soumis',
            self::VALIDE    => 'Validé',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::BROUILLON => 'gray',
            self::SOUMIS    => 'warning',
            self::VALIDE    => 'success',
        };
    }
}

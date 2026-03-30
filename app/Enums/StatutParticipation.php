<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatutParticipation: string implements HasLabel, HasColor
{
    case INSCRIT  = 'inscrit';
    case PRESENT  = 'present';
    case ABSENT   = 'absent';
    case CERTIFIE = 'certifie';

    public function getLabel(): string
    {
        return match ($this) {
            self::INSCRIT  => 'Inscrit',
            self::PRESENT  => 'Présent',
            self::ABSENT   => 'Absent',
            self::CERTIFIE => 'Certifié',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::INSCRIT  => 'info',
            self::PRESENT  => 'success',
            self::ABSENT   => 'danger',
            self::CERTIFIE => 'warning',
        };
    }
}

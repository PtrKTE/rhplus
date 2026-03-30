<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatutFormation: string implements HasLabel, HasColor
{
    case PLANIFIE  = 'planifie';
    case EN_COURS  = 'en_cours';
    case TERMINE   = 'termine';
    case ANNULE    = 'annule';

    public function getLabel(): string
    {
        return match ($this) {
            self::PLANIFIE => 'Planifié',
            self::EN_COURS => 'En cours',
            self::TERMINE  => 'Terminé',
            self::ANNULE   => 'Annulé',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PLANIFIE => 'info',
            self::EN_COURS => 'warning',
            self::TERMINE  => 'success',
            self::ANNULE   => 'danger',
        };
    }
}

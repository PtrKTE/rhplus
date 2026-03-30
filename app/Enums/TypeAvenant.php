<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TypeAvenant: string implements HasLabel, HasColor
{
    case CHANGEMENT_POSTE   = 'changement_poste';
    case CHANGEMENT_SALAIRE = 'changement_salaire';
    case PROLONGATION       = 'prolongation';
    case AUTRES             = 'autres';

    public function getLabel(): string
    {
        return match($this) {
            self::CHANGEMENT_POSTE   => 'Changement de poste',
            self::CHANGEMENT_SALAIRE => 'Changement de salaire',
            self::PROLONGATION       => 'Prolongation',
            self::AUTRES             => 'Autres',
        };
    }

    public function getColor(): string|array|null
    {
        return match($this) {
            self::CHANGEMENT_POSTE   => 'info',
            self::CHANGEMENT_SALAIRE => 'warning',
            self::PROLONGATION       => 'success',
            self::AUTRES             => 'gray',
        };
    }
}

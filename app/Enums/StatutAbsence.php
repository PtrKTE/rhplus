<?php
namespace App\Enums;

enum StatutAbsence: string
{
    case EN_ATTENTE      = 'en_attente';
    case APPROUVE_MANAGER = 'approuve_manager';
    case APPROUVE_RH     = 'approuve_rh';
    case REFUSE          = 'refuse';
    case VALIDE          = 'valide';
    case INJUSTIFIE      = 'injustifie';

    public function label(): string
    {
        return match ($this) {
            self::EN_ATTENTE       => 'En attente',
            self::APPROUVE_MANAGER => 'Approuvé Manager',
            self::APPROUVE_RH      => 'Approuvé RH',
            self::REFUSE           => 'Refusé',
            self::VALIDE           => 'Validé',
            self::INJUSTIFIE       => 'Injustifié',
        };
    }
}

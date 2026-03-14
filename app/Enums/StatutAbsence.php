<?php
namespace App\Enums;
enum StatutAbsence: string {
    case VALIDE = 'valide';
    case INJUSTIFIE = 'injustifie';
    case EN_ATTENTE = 'en_attente';
}

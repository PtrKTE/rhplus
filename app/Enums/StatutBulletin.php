<?php
namespace App\Enums;
enum StatutBulletin: string {
    case BROUILLON = 'brouillon';
    case VALIDE = 'valide';
    case PAYE = 'paye';
}

<?php
namespace App\Enums;
enum StatutConge: string {
    case EN_ATTENTE = 'en_attente';
    case APPROUVE_MANAGER = 'approuve_manager';
    case APPROUVE_RH = 'approuve_rh';
    case REFUSE = 'refuse';
    case ANNULE = 'annule';
}

<?php
namespace App\Enums;
enum StatutContrat: string {
    case ACTIF = 'actif';
    case TERMINE = 'termine';
    case RESILIE = 'resilie';
    case CONVERTI_CDI = 'converti_cdi';
}

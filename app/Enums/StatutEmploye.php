<?php
namespace App\Enums;
enum StatutEmploye: string {
    case STAGE_ECOLE = 'stage_ecole';
    case STAGE_PRO = 'stage_pro';
    case ESSAI = 'essai';
    case ACTIF = 'actif';
    case SUSPENDU = 'suspendu';
    case SORTI = 'sorti';
}

<?php

namespace App\Filament\Espace\Pages;

use App\Models\Employe;
use Filament\Pages\Page;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;

class MonProfil extends Page implements HasInfolists
{
    use InteractsWithInfolists;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationLabel = 'Mon Profil';
    protected static ?string $title = 'Mon Profil';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.espace.pages.mon-profil';

    public function getEmploye(): ?Employe
    {
        return auth()->user()?->employe;
    }

    public function profilInfolist(Infolist $infolist): Infolist
    {
        $employe = $this->getEmploye();

        if (!$employe) {
            return $infolist->state([]);
        }

        return $infolist
            ->record($employe)
            ->schema([
                Section::make('Informations personnelles')
                    ->columns(3)
                    ->schema([
                        ImageEntry::make('photo_path')
                            ->label('Photo')
                            ->circular()
                            ->defaultImageUrl(url('/images/default-avatar.png')),
                        TextEntry::make('matricule')->label('Matricule'),
                        TextEntry::make('nom_complet')->label('Nom complet'),
                        TextEntry::make('date_naissance')->label('Date de naissance')->date('d/m/Y'),
                        TextEntry::make('nationalite')->label('Nationalité'),
                        TextEntry::make('situation_familiale')->label('Situation familiale'),
                        TextEntry::make('nb_enfants')->label('Enfants'),
                    ]),
                Section::make('Poste actuel')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('poste.intitule')->label('Poste'),
                        TextEntry::make('direction.libelle')->label('Direction'),
                        TextEntry::make('service.libelle')->label('Service'),
                        TextEntry::make('equipe.nom')->label('Équipe'),
                        TextEntry::make('date_embauche')->label('Date d\'embauche')->date('d/m/Y'),
                        TextEntry::make('statut')->label('Statut')->badge(),
                    ]),
                Section::make('Contact')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('telephone')->label('Téléphone'),
                        TextEntry::make('email_pro')->label('Email professionnel'),
                    ]),
            ]);
    }
}

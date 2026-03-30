<?php
namespace App\Filament\Direction\Resources;

use App\Enums\StatutEmploye;
use App\Filament\Direction\Resources\EffectifResource\Pages;
use App\Models\Employe;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EffectifResource extends Resource
{
    protected static ?string $model = Employe::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Effectif';
    protected static ?string $label = 'Employé';
    protected static ?string $pluralLabel = 'Effectif';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form { return $form->schema([]); }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('matricule')
                    ->label('Matricule')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nom_complet')
                    ->label('Nom complet')
                    ->searchable(['nom', 'prenoms'])
                    ->sortable('nom'),
                Tables\Columns\TextColumn::make('poste.intitule')
                    ->label('Poste')
                    ->sortable(),
                Tables\Columns\TextColumn::make('direction.libelle')
                    ->label('Direction')
                    ->sortable(),
                Tables\Columns\TextColumn::make('service.libelle')
                    ->label('Service')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors([
                        'success' => StatutEmploye::ACTIF->value,
                        'warning' => StatutEmploye::ESSAI->value,
                        'danger'  => StatutEmploye::SUSPENDU->value,
                    ]),
                Tables\Columns\TextColumn::make('date_embauche')
                    ->label("Date d'embauche")
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options(collect(StatutEmploye::cases())->pluck('value', 'value')),
                Tables\Filters\SelectFilter::make('direction_id')
                    ->label('Direction')
                    ->relationship('direction', 'libelle'),
                Tables\Filters\SelectFilter::make('poste_id')
                    ->label('Poste')
                    ->relationship('poste', 'intitule'),
            ])
            ->defaultSort('nom');
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListEffectif::route('/')];
    }
}

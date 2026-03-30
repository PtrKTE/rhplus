<?php
namespace App\Filament\Superviseur\Resources;

use App\Enums\StatutEmploye;
use App\Filament\Superviseur\Resources\MonEquipeResource\Pages;
use App\Models\Employe;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MonEquipeResource extends Resource
{
    protected static ?string $model = Employe::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Mon équipe';
    protected static ?string $label = 'Membre';
    protected static ?string $pluralLabel = 'Mon équipe';
    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();
        return parent::getEloquentQuery()
            ->where('superviseur_id', $user?->employe_id)
            ->orWhereHas('equipe', fn ($q) => $q->where('superviseur_id', $user?->employe_id));
    }

    public static function form(Form $form): Form { return $form->schema([]); }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('matricule')->label('Matricule')->searchable(),
                Tables\Columns\TextColumn::make('nom')->label('Nom')->searchable(),
                Tables\Columns\TextColumn::make('prenoms')->label('Prénoms')->searchable(),
                Tables\Columns\TextColumn::make('poste.intitule')->label('Poste'),
                Tables\Columns\TextColumn::make('telephone')->label('Téléphone'),
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors([
                        'success' => StatutEmploye::ACTIF->value,
                        'warning' => StatutEmploye::ESSAI->value,
                        'danger'  => StatutEmploye::SUSPENDU->value,
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')->options(collect(StatutEmploye::cases())->pluck('value', 'value')),
            ])
            ->emptyStateHeading('Aucun membre dans votre équipe');
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListMonEquipe::route('/')];
    }
}

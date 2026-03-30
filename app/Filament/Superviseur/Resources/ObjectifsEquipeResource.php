<?php
namespace App\Filament\Superviseur\Resources;

use App\Filament\Superviseur\Resources\ObjectifsEquipeResource\Pages;
use App\Models\ObjectifCommercial;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ObjectifsEquipeResource extends Resource
{
    protected static ?string $model = ObjectifCommercial::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Objectifs équipe';
    protected static ?string $label = 'Objectif';
    protected static ?string $pluralLabel = 'Objectifs de l\'équipe';
    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();
        return parent::getEloquentQuery()
            ->whereHas('employe', fn ($q) => $q->where('superviseur_id', $user?->employe_id))
            ->orderByDesc('annee')
            ->orderByDesc('mois');
    }

    public static function form(Form $form): Form { return $form->schema([]); }

    public static function table(Table $table): Table
    {
        $mois = ['', 'Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom')
                    ->label('Employé')
                    ->formatStateUsing(fn ($record) => $record->employe?->nom_complet ?? '-'),
                Tables\Columns\TextColumn::make('mois')->label('Mois')->formatStateUsing(fn ($s) => $mois[$s] ?? $s),
                Tables\Columns\TextColumn::make('annee')->label('Année'),
                Tables\Columns\TextColumn::make('produit')->label('Produit'),
                Tables\Columns\TextColumn::make('zone')->label('Zone'),
                Tables\Columns\TextColumn::make('objectif_fcfa')->label('Objectif')->numeric()->suffix(' F'),
                Tables\Columns\TextColumn::make('realise_fcfa')->label('Réalisé')->numeric()->suffix(' F'),
                Tables\Columns\TextColumn::make('taux_realisation')->label('Taux')->suffix('%')
                    ->color(fn ($state) => $state >= 100 ? 'success' : ($state >= 75 ? 'warning' : 'danger')),
                Tables\Columns\IconColumn::make('alerte_faute')->label('Alerte')->boolean(),
            ])
            ->emptyStateHeading('Aucun objectif pour votre équipe');
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListObjectifsEquipe::route('/')];
    }
}

<?php
namespace App\Filament\Espace\Resources;

use App\Enums\StatutBulletin;
use App\Filament\Espace\Resources\MesBulletinsResource\Pages;
use App\Models\BulletinPaie;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MesBulletinsResource extends Resource
{
    protected static ?string $model = BulletinPaie::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Mes bulletins';
    protected static ?string $label = 'Bulletin de paie';
    protected static ?string $pluralLabel = 'Mes bulletins de paie';
    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('employe_id', auth()->user()?->employe_id)
            ->orderByDesc('periode_annee')
            ->orderByDesc('periode_mois');
    }

    public static function form(Form $form): Form { return $form->schema([]); }

    public static function table(Table $table): Table
    {
        $mois = ['', 'Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('periode_mois')
                    ->label('Mois')
                    ->formatStateUsing(fn ($state) => $mois[$state] ?? $state),
                Tables\Columns\TextColumn::make('periode_annee')->label('Année'),
                Tables\Columns\TextColumn::make('salaire_base')->label('Base')->numeric()->suffix(' FCFA'),
                Tables\Columns\TextColumn::make('total_brut')->label('Brut')->numeric()->suffix(' FCFA'),
                Tables\Columns\TextColumn::make('total_retenues')->label('Retenues')->numeric()->suffix(' FCFA'),
                Tables\Columns\TextColumn::make('salaire_net')->label('Net')->numeric()->suffix(' FCFA')->color('success')->weight('bold'),
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors(['warning' => StatutBulletin::BROUILLON->value, 'info' => StatutBulletin::VALIDE->value, 'success' => StatutBulletin::PAYE->value]),
            ])
            ->emptyStateHeading('Aucun bulletin disponible');
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListMesBulletins::route('/')];
    }
}

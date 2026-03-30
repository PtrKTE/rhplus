<?php
namespace App\Filament\Superviseur\Resources;

use App\Enums\StatutConge;
use App\Filament\Superviseur\Resources\ValidationCongesResource\Pages;
use App\Models\Conge;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;

class ValidationCongesResource extends Resource
{
    protected static ?string $model = Conge::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Validation congés';
    protected static ?string $label = 'Demande de congé';
    protected static ?string $pluralLabel = 'Validation des congés';
    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();
        return parent::getEloquentQuery()
            ->whereHas('employe', fn ($q) => $q->where('superviseur_id', $user?->employe_id))
            ->whereIn('statut', [StatutConge::EN_ATTENTE, StatutConge::APPROUVE_MANAGER])
            ->latest();
    }

    public static function form(Form $form): Form { return $form->schema([]); }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom')
                    ->label('Employé')
                    ->formatStateUsing(fn ($record) => $record->employe?->nom_complet ?? '-'),
                Tables\Columns\TextColumn::make('date_debut')->label('Du')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('date_fin')->label('Au')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('nb_jours')->label('Jours'),
                Tables\Columns\TextColumn::make('motif')->label('Motif')->limit(40),
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors([
                        'gray'    => StatutConge::EN_ATTENTE->value,
                        'warning' => StatutConge::APPROUVE_MANAGER->value,
                    ]),
                Tables\Columns\TextColumn::make('created_at')->label('Demandé le')->date('d/m/Y'),
            ])
            ->actions([
                Action::make('approuver')
                    ->label('Approuver')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Conge $r) => $r->statut === StatutConge::EN_ATTENTE)
                    ->action(fn (Conge $r) => $r->update([
                        'statut' => StatutConge::APPROUVE_MANAGER,
                        'valide_manager_id' => auth()->id(),
                        'valide_manager_le' => now(),
                    ])),
                Action::make('refuser')
                    ->label('Refuser')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Conge $r) => $r->statut === StatutConge::EN_ATTENTE)
                    ->action(fn (Conge $r) => $r->update([
                        'statut' => StatutConge::REFUSE,
                        'valide_manager_id' => auth()->id(),
                        'valide_manager_le' => now(),
                    ])),
            ])
            ->emptyStateHeading('Aucune demande en attente');
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListValidationConges::route('/')];
    }
}

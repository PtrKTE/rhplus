<?php

namespace App\Filament\Superviseur\Resources;

use App\Enums\StatutAbsence;
use App\Filament\Superviseur\Resources\ValidationAbsencesResource\Pages;
use App\Models\Absence;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;

class ValidationAbsencesResource extends Resource
{
    protected static ?string $model = Absence::class;

    protected static ?string $slug = 'validation-absences';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Validation absences';

    protected static ?string $label = 'Absence à valider';

    protected static ?string $pluralLabel = 'Validation des absences';

    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();

        return parent::getEloquentQuery()
            ->whereHas('employe', fn ($q) => $q->where('superviseur_id', $user?->employe_id))
            ->where('statut', StatutAbsence::EN_ATTENTE)
            ->latest();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom')
                    ->label('Employé')
                    ->formatStateUsing(fn ($record) => $record->employe?->nom_complet ?? '-'),
                Tables\Columns\TextColumn::make('typeAbsence.libelle')
                    ->label('Type'),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Du')
                    ->date('d/m/Y'),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Au')
                    ->date('d/m/Y'),
                Tables\Columns\TextColumn::make('nb_jours')
                    ->label('Jours'),
                Tables\Columns\TextColumn::make('motif')
                    ->label('Motif')
                    ->limit(40),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Déposé le')
                    ->date('d/m/Y'),
            ])
            ->actions([
                Action::make('approuver')
                    ->label('Approuver')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approuver cette absence ?')
                    ->action(fn (Absence $record) => $record->update([
                        'statut'            => StatutAbsence::APPROUVE_MANAGER,
                        'valide_manager_id' => auth()->id(),
                        'valide_manager_le' => now(),
                    ])),

                Action::make('refuser')
                    ->label('Refuser')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->form([
                        \Filament\Forms\Components\Textarea::make('commentaire_refus')
                            ->label('Motif du refus')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function (Absence $record, array $data): void {
                        $record->update([
                            'statut'            => StatutAbsence::REFUSE,
                            'commentaire_refus' => $data['commentaire_refus'],
                        ]);
                    }),
            ])
            ->emptyStateHeading('Aucune absence en attente de validation');
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListValidationAbsences::route('/'),
        ];
    }
}

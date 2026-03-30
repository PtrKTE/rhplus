<?php

namespace App\Filament\Resources;

use App\Enums\StatutAbsence;
use App\Filament\Resources\AbsenceResource\Pages;
use App\Models\Absence;
use App\Models\Employe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AbsenceResource extends Resource
{
    protected static ?string $model = Absence::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationGroup = 'Gestion du temps';

    protected static ?string $label = 'Absence';

    protected static ?string $pluralLabel = 'Absences';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(2)
            ->schema([
                Forms\Components\Select::make('employe_id')
                    ->label('Employé')
                    ->relationship('employe')
                    ->getSearchResultsUsing(fn (string $search): array =>
                        Employe::where('nom', 'like', "%{$search}%")
                            ->orWhere('prenoms', 'like', "%{$search}%")
                            ->orWhere('matricule', 'like', "%{$search}%")
                            ->limit(50)
                            ->get()
                            ->pluck('nom_complet', 'id')
                            ->toArray()
                    )
                    ->getOptionLabelUsing(fn ($value): ?string =>
                        Employe::find($value)?->nom_complet
                    )
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('type_absence_id')
                    ->label('Type d\'absence')
                    ->relationship('typeAbsence', 'libelle')
                    ->required(),
                Forms\Components\DatePicker::make('date_debut')
                    ->label('Date de début')
                    ->required(),
                Forms\Components\DatePicker::make('date_fin')
                    ->label('Date de fin')
                    ->required(),
                Forms\Components\TextInput::make('nb_jours')
                    ->label('Nombre de jours')
                    ->numeric(),
                Forms\Components\Select::make('statut')
                    ->label('Statut')
                    ->options(collect(StatutAbsence::cases())->mapWithKeys(
                        fn ($case) => [$case->value => $case->label()]
                    ))
                    ->required()
                    ->default(StatutAbsence::EN_ATTENTE->value),
                Forms\Components\Textarea::make('motif')
                    ->label('Motif')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('commentaire_refus')
                    ->label('Commentaire de refus')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('justificatif_path')
                    ->label('Justificatif')
                    ->directory('justificatifs')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_debut', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(['nom', 'prenoms']),
                Tables\Columns\TextColumn::make('typeAbsence.libelle')
                    ->label('Type d\'absence'),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Date de début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Date de fin')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nb_jours')
                    ->label('Nb jours'),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (StatutAbsence $state): string => match ($state) {
                        StatutAbsence::APPROUVE_RH      => 'success',
                        StatutAbsence::VALIDE            => 'success',
                        StatutAbsence::REFUSE            => 'danger',
                        StatutAbsence::INJUSTIFIE        => 'danger',
                        StatutAbsence::EN_ATTENTE        => 'warning',
                        StatutAbsence::APPROUVE_MANAGER  => 'info',
                    })
                    ->formatStateUsing(fn (StatutAbsence $state): string => $state->label()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(collect(StatutAbsence::cases())->mapWithKeys(
                        fn ($case) => [$case->value => $case->label()]
                    )),
                Tables\Filters\SelectFilter::make('typeAbsence')
                    ->label('Type d\'absence')
                    ->relationship('typeAbsence', 'libelle'),
                Tables\Filters\Filter::make('dates')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Du'),
                        Forms\Components\DatePicker::make('date_to')
                            ->label('Au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date_debut', '>=', $date),
                            )
                            ->when(
                                $data['date_to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date_fin', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Action::make('approuver_manager')
                    ->label('Approuver Manager')
                    ->icon('heroicon-m-check')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Approbation Manager')
                    ->modalDescription('Confirmer l\'approbation manager de cette absence ?')
                    ->visible(fn (Absence $record): bool => $record->statut === StatutAbsence::EN_ATTENTE)
                    ->action(fn (Absence $record) => $record->update([
                        'statut'             => StatutAbsence::APPROUVE_MANAGER,
                        'valide_manager_id'  => auth()->id(),
                        'valide_manager_le'  => now(),
                    ])),

                Action::make('approuver_rh')
                    ->label('Approuver RH')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approbation RH')
                    ->modalDescription('Confirmer l\'approbation RH de cette absence ? Le statut passera à « Approuvé RH ».')
                    ->visible(fn (Absence $record): bool => $record->statut === StatutAbsence::APPROUVE_MANAGER)
                    ->action(fn (Absence $record) => $record->update([
                        'statut'       => StatutAbsence::APPROUVE_RH,
                        'valide_rh_id' => auth()->id(),
                        'valide_rh_le' => now(),
                    ])),

                Action::make('refuser')
                    ->label('Refuser')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->modalHeading('Refus de l\'absence')
                    ->form([
                        Forms\Components\Textarea::make('commentaire_refus')
                            ->label('Motif du refus')
                            ->required()
                            ->rows(3),
                    ])
                    ->visible(fn (Absence $record): bool => in_array($record->statut, [
                        StatutAbsence::EN_ATTENTE,
                        StatutAbsence::APPROUVE_MANAGER,
                    ]))
                    ->action(function (Absence $record, array $data): void {
                        $record->update([
                            'statut'             => StatutAbsence::REFUSE,
                            'commentaire_refus'  => $data['commentaire_refus'],
                        ]);
                    }),

                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAbsences::route('/'),
            'create' => Pages\CreateAbsence::route('/create'),
            'edit'   => Pages\EditAbsence::route('/{record}/edit'),
        ];
    }
}

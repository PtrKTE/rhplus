<?php

namespace App\Filament\Resources;

use App\Enums\StatutConge;
use App\Filament\Resources\CongeResource\Pages;
use App\Models\Conge;
use App\Models\Employe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class CongeResource extends Resource
{
    protected static ?string $model = Conge::class;

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $navigationGroup = 'Gestion du temps';

    protected static ?string $label = 'Congé';

    protected static ?string $pluralLabel = 'Congés';

    public static function form(Form $form): Form
    {
        return $form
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
                            ->get()->pluck('nom_complet', 'id')
                            ->toArray()
                    )
                    ->getOptionLabelUsing(fn ($value): ?string =>
                        Employe::find($value)?->nom_complet
                    )
                    ->searchable()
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
                Forms\Components\Textarea::make('motif')
                    ->label('Motif'),
                Forms\Components\Select::make('statut')
                    ->label('Statut')
                    ->options(StatutConge::class)
                    ->default('en_attente'),
                Forms\Components\Textarea::make('commentaire_refus')
                    ->label('Commentaire de refus')
                    ->visible(fn (Forms\Get $get): bool => $get('statut') === 'refuse'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(['nom', 'prenoms']),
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
                    ->color(fn ($state): string => match (is_string($state) ? $state : $state->value) {
                        'en_attente' => 'warning',
                        'approuve_manager' => 'info',
                        'approuve_rh' => 'success',
                        'refuse' => 'danger',
                        'annule' => 'gray',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutConge::class),
                Tables\Filters\SelectFilter::make('employe')
                    ->label('Employé')
                    ->relationship('employe', 'nom'),
            ])
            ->actions([
                Tables\Actions\Action::make('approve_manager')
                    ->label('Approuver (Manager)')
                    ->icon('heroicon-o-check')
                    ->color('info')
                    ->requiresConfirmation()
                    ->visible(fn (Conge $record): bool => $record->statut === 'en_attente')
                    ->action(function (Conge $record): void {
                        $record->update(['statut' => 'approuve_manager']);
                        Notification::make()
                            ->title('Congé approuvé par le manager')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('approve_rh')
                    ->label('Approuver (RH)')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Conge $record): bool => $record->statut === 'approuve_manager')
                    ->action(function (Conge $record): void {
                        $record->update(['statut' => 'approuve_rh']);
                        Notification::make()
                            ->title('Congé approuvé par les RH')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('refuse')
                    ->label('Refuser')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->form([
                        Forms\Components\Textarea::make('commentaire_refus')
                            ->label('Motif du refus')
                            ->required(),
                    ])
                    ->visible(fn (Conge $record): bool => in_array($record->statut, ['en_attente', 'approuve_manager']))
                    ->action(function (Conge $record, array $data): void {
                        $record->update([
                            'statut' => 'refuse',
                            'commentaire_refus' => $data['commentaire_refus'],
                        ]);
                        Notification::make()
                            ->title('Congé refusé')
                            ->danger()
                            ->send();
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
            'index' => Pages\ListConges::route('/'),
            'create' => Pages\CreateConge::route('/create'),
            'edit' => Pages\EditConge::route('/{record}/edit'),
        ];
    }
}

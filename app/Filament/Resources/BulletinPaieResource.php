<?php

namespace App\Filament\Resources;

use App\Enums\StatutBulletin;
use App\Filament\Resources\BulletinPaieResource\Pages;
use App\Models\BulletinPaie;
use App\Models\Contrat;
use App\Models\Employe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BulletinPaieResource extends Resource
{
    protected static ?string $model = BulletinPaie::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Paie';

    protected static ?string $label = 'Bulletin de paie';

    protected static ?string $pluralLabel = 'Bulletins de paie';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(2)
            ->schema([
                Forms\Components\Select::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                    ->searchable()
                    ->required()
                    ->live(),
                Forms\Components\Select::make('contrat_id')
                    ->label('Contrat')
                    ->options(fn (Forms\Get $get) => $get('employe_id')
                        ? Contrat::where('employe_id', $get('employe_id'))->pluck('numero_contrat', 'id')
                        : []
                    )
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('periode_mois')
                    ->label('Mois')
                    ->options([
                        1 => 'Janvier',
                        2 => 'Février',
                        3 => 'Mars',
                        4 => 'Avril',
                        5 => 'Mai',
                        6 => 'Juin',
                        7 => 'Juillet',
                        8 => 'Août',
                        9 => 'Septembre',
                        10 => 'Octobre',
                        11 => 'Novembre',
                        12 => 'Décembre',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('periode_annee')
                    ->label('Année')
                    ->numeric()
                    ->default(now()->year)
                    ->required(),

                Forms\Components\Fieldset::make('Rémunération')
                    ->schema([
                        Forms\Components\TextInput::make('salaire_base')
                            ->label('Salaire de base')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('anciennete')
                            ->label('Ancienneté')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('sursalaire')
                            ->label('Sursalaire')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('primes')
                            ->label('Primes')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('deduction_absence')
                            ->label('Déduction absence')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('total_brut')
                            ->label('Total brut')
                            ->numeric()
                            ->prefix('FCFA'),
                    ])
                    ->columns(2),

                Forms\Components\Fieldset::make('Retenues')
                    ->schema([
                        Forms\Components\TextInput::make('retenue_its')
                            ->label('Retenue ITS')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('retenue_ricf')
                            ->label('Retenue RICF')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('retenue_cr')
                            ->label('Retenue CR')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('total_retenues')
                            ->label('Total retenues')
                            ->numeric()
                            ->prefix('FCFA'),
                    ])
                    ->columns(2),

                Forms\Components\Fieldset::make('Net')
                    ->schema([
                        Forms\Components\TextInput::make('premier_net')
                            ->label('Premier net')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('indemnite_transport')
                            ->label('Indemnité de transport')
                            ->numeric()
                            ->prefix('FCFA')
                            ->default(30000),
                        Forms\Components\TextInput::make('salaire_net')
                            ->label('Salaire net')
                            ->numeric()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('cnps_patronal')
                            ->label('CNPS patronal')
                            ->numeric()
                            ->prefix('FCFA'),
                    ])
                    ->columns(2),

                Forms\Components\Select::make('statut')
                    ->label('Statut')
                    ->options(StatutBulletin::class)
                    ->default('brouillon'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('periode_annee', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Période')
                    ->state(fn ($record): string => $record->periode_mois . '/' . $record->periode_annee)
                    ->sortable(['periode_annee', 'periode_mois']),
                Tables\Columns\TextColumn::make('salaire_base')
                    ->label('Salaire de base')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_brut')
                    ->label('Total brut')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_retenues')
                    ->label('Total retenues')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('salaire_net')
                    ->label('Salaire net')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn ($state): string => match (is_string($state) ? $state : $state->value) {
                        'brouillon' => 'warning',
                        'valide' => 'info',
                        'paye' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutBulletin::class),
                Tables\Filters\SelectFilter::make('periode_annee')
                    ->label('Année')
                    ->options(fn () => BulletinPaie::query()
                        ->distinct()
                        ->pluck('periode_annee', 'periode_annee')
                        ->toArray()
                    ),
                Tables\Filters\SelectFilter::make('periode_mois')
                    ->label('Mois')
                    ->options([
                        1 => 'Janvier', 2 => 'Février', 3 => 'Mars',
                        4 => 'Avril', 5 => 'Mai', 6 => 'Juin',
                        7 => 'Juillet', 8 => 'Août', 9 => 'Septembre',
                        10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
                    ]),
                Tables\Filters\SelectFilter::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::orderBy('nom')->get()->pluck('nom_complet', 'id'))
                    ->searchable(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('exporter')
                    ->label('Exporter Excel')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return \Maatwebsite\Excel\Facades\Excel::download(
                            new \App\Exports\BulletinsPaieExport(now()->year),
                            'bulletins_' . now()->year . '_' . now()->format('m') . '.xlsx'
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('telecharger_pdf')
                    ->label('PDF')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('success')
                    ->action(function (BulletinPaie $record) {
                        $service = new \App\Services\BulletinPdfService();
                        $path = $service->sauvegarder($record);
                        return response()->download(storage_path('app/public/' . $path));
                    }),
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
            'index' => Pages\ListBulletinsPaie::route('/'),
            'create' => Pages\CreateBulletinPaie::route('/create'),
            'edit' => Pages\EditBulletinPaie::route('/{record}/edit'),
        ];
    }
}

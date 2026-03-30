<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JourFerieResource\Pages;
use App\Models\JourFerie;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JourFerieResource extends Resource
{
    protected static ?string $model = JourFerie::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Configuration';

    protected static ?string $label = 'Jour férié';

    protected static ?string $pluralLabel = 'Jours fériés';

    /** Déduit le type depuis le libellé */
    private static function typeFromLibelle(string $libelle): string
    {
        $lower = mb_strtolower($libelle);

        if (str_contains($lower, 'aïd') || str_contains($lower, 'aid') || str_contains($lower, 'tabaski')
            || str_contains($lower, 'korité') || str_contains($lower, 'korite')
            || str_contains($lower, 'maouloud') || str_contains($lower, 'ramadan')) {
            return 'islamique';
        }

        if (str_contains($lower, 'pâques') || str_contains($lower, 'paques')
            || str_contains($lower, 'vendredi saint') || str_contains($lower, 'ascension')
            || str_contains($lower, 'pentecôte') || str_contains($lower, 'assomption')
            || str_contains($lower, 'noël') || str_contains($lower, 'noel')
            || str_contains($lower, 'toussaint')) {
            return 'chretien';
        }

        return 'civil';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('date')
                    ->label('Date')
                    ->required()
                    ->displayFormat('d/m/Y')
                    ->native(false),
                Forms\Components\TextInput::make('libelle')
                    ->label('Libellé')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Toggle::make('recurrent')
                    ->label('Récurrent (chaque année)')
                    ->helperText('Les fêtes à date fixe sont récurrentes. Les fêtes islamiques/mobiles ne le sont pas.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable()
                    ->description(fn (JourFerie $record): string =>
                        $record->date ? ucfirst($record->date->locale('fr')->isoFormat('dddd')) : ''
                    ),
                Tables\Columns\TextColumn::make('libelle')
                    ->label('Libellé')
                    ->searchable()
                    ->weight('medium'),
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Type')
                    ->getStateUsing(fn (JourFerie $record): string =>
                        self::typeFromLibelle($record->libelle)
                    )
                    ->colors([
                        'success' => 'civil',
                        'warning' => 'islamique',
                        'info'    => 'chretien',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'civil'     => 'Fête civile',
                        'islamique' => 'Islamique',
                        'chretien'  => 'Chrétienne',
                        default     => $state,
                    }),
                Tables\Columns\IconColumn::make('recurrent')
                    ->label('Récurrent')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('annee')
                    ->label('Année')
                    ->options(function (): array {
                        $current = (int) now()->year;
                        return array_combine(
                            range($current - 1, $current + 2),
                            range($current - 1, $current + 2)
                        );
                    })
                    ->query(function ($query, array $data): void {
                        if (! empty($data['value'])) {
                            $query->whereYear('date', $data['value']);
                        }
                    })
                    ->default((string) now()->year),
                Tables\Filters\TernaryFilter::make('recurrent')
                    ->label('Récurrent'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('alimenter_2026')
                    ->label('Alimenter 2026')
                    ->icon('heroicon-o-calendar')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Alimenter les jours fériés 2026')
                    ->modalDescription('Cette action va insérer les 14 jours fériés officiels de Côte d\'Ivoire pour l\'année 2026 (si non existants). Les 3 dates islamiques sont des projections soumises à confirmation lunaire.')
                    ->action(function (): void {
                        $companyId = session('company_id', 1);

                        $jours2026 = [
                            // Fêtes civiles fixes
                            ['date' => '2026-01-01', 'libelle' => "Jour de l'An",                   'recurrent' => true],
                            ['date' => '2026-05-01', 'libelle' => 'Fête du Travail',                 'recurrent' => true],
                            ['date' => '2026-08-07', 'libelle' => 'Fête Nationale',                  'recurrent' => true],
                            ['date' => '2026-11-01', 'libelle' => 'Toussaint',                       'recurrent' => true],
                            ['date' => '2026-11-15', 'libelle' => 'Journée nationale de la Paix',    'recurrent' => true],
                            ['date' => '2026-12-25', 'libelle' => 'Noël',                            'recurrent' => true],
                            // Fêtes chrétiennes mobiles (Pâques : 5 avril 2026)
                            ['date' => '2026-04-03', 'libelle' => 'Vendredi saint',                  'recurrent' => false],
                            ['date' => '2026-04-06', 'libelle' => 'Lundi de Pâques',                 'recurrent' => false],
                            ['date' => '2026-05-14', 'libelle' => 'Ascension',                       'recurrent' => false],
                            ['date' => '2026-05-25', 'libelle' => 'Lundi de Pentecôte',              'recurrent' => false],
                            ['date' => '2026-08-15', 'libelle' => 'Assomption',                      'recurrent' => true],
                            // Fêtes islamiques 2026 (projections — soumises à observation lunaire)
                            ['date' => '2026-03-20', 'libelle' => 'Aïd el-Fitr (Korité)',            'recurrent' => false],
                            ['date' => '2026-05-27', 'libelle' => 'Aïd el-Adha (Tabaski)',           'recurrent' => false],
                            ['date' => '2026-08-25', 'libelle' => 'Maouloud',                        'recurrent' => false],
                        ];

                        $inserted = 0;
                        foreach ($jours2026 as $jour) {
                            $exists = JourFerie::where('company_id', $companyId)
                                ->whereDate('date', $jour['date'])
                                ->exists();

                            if (! $exists) {
                                JourFerie::create(array_merge($jour, ['company_id' => $companyId]));
                                $inserted++;
                            }
                        }

                        Notification::make()
                            ->title($inserted > 0
                                ? "{$inserted} jours fériés 2026 ajoutés avec succès."
                                : 'Les jours fériés 2026 existent déjà.')
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index'  => Pages\ListJoursFeries::route('/'),
            'create' => Pages\CreateJourFerie::route('/create'),
            'edit'   => Pages\EditJourFerie::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HistoriqueResource\Pages;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Spatie\Activitylog\Models\Activity;

class HistoriqueResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $label = 'Historique';

    protected static ?string $pluralLabel = 'Historique des modifications';

    protected static ?int $navigationSort = 90;

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->width('160px'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Type')
                    ->formatStateUsing(function (?string $state): string {
                        if (!$state) {
                            return '—';
                        }
                        $parts = explode('\\', $state);
                        return end($parts);
                    })
                    ->badge()
                    ->color(fn (?string $state): string => match(class_basename($state ?? '')) {
                        'Employe'     => 'success',
                        'Contrat'     => 'info',
                        'Conge'       => 'warning',
                        'Utilisateur' => 'danger',
                        default       => 'gray',
                    }),

                Tables\Columns\TextColumn::make('causer.name')
                    ->label('Par')
                    ->default('Système')
                    ->searchable(),

                Tables\Columns\TextColumn::make('properties')
                    ->label('Modifications')
                    ->formatStateUsing(function ($state): string {
                        if (!$state) {
                            return '—';
                        }

                        $data = is_array($state) ? $state : json_decode(json_encode($state), true);

                        if (empty($data)) {
                            return '—';
                        }

                        $old = $data['old'] ?? [];
                        $new = $data['attributes'] ?? [];

                        if (empty($old) && empty($new)) {
                            return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                        }

                        $lines = [];
                        foreach ($new as $field => $newVal) {
                            $oldVal = $old[$field] ?? null;
                            $newDisplay = is_array($newVal) ? json_encode($newVal) : (string)$newVal;
                            $oldDisplay = is_array($oldVal) ? json_encode($oldVal) : (string)($oldVal ?? '—');
                            $lines[] = "{$field}: {$oldDisplay} → {$newDisplay}";
                        }

                        return implode("\n", $lines) ?: '—';
                    })
                    ->wrap()
                    ->extraAttributes(['style' => 'font-size:0.75rem; white-space:pre-line; font-family:monospace;']),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject_type')
                    ->label('Type de modèle')
                    ->options([
                        'App\\Models\\Employe'     => 'Employé',
                        'App\\Models\\Contrat'     => 'Contrat',
                        'App\\Models\\Conge'       => 'Congé',
                        'App\\Models\\Utilisateur' => 'Utilisateur',
                    ]),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from')->label('Du'),
                        \Filament\Forms\Components\DatePicker::make('until')->label('Au'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'],  fn ($q) => $q->whereDate('created_at', '>=', $data['from']))
                            ->when($data['until'], fn ($q) => $q->whereDate('created_at', '<=', $data['until']));
                    }),
            ])
            ->actions([])
            ->bulkActions([])
            ->paginated([25, 50, 100]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHistoriques::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}

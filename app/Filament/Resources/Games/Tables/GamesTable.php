<?php

namespace App\Filament\Resources\Games\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GamesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tipo')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'torneo' => 'warning',
                        'partido' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                ImageColumn::make('rival_logo')
                    ->label('Logo Rival')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl('/images/logo.png'),
                TextColumn::make('encuentro')
                    ->label('Rival / Torneo')
                    ->state(fn ($record) => $record->tipo === 'torneo' ? ($record->nombre_torneo ?? 'Torneo') : ($record->rival ?? 'Partido'))
                    ->searchable(query: function ($query, string $search) {
                        $query->where('rival', 'like', "%{$search}%")
                              ->orWhere('nombre_torneo', 'like', "%{$search}%");
                    })
                    ->sortable(),
                TextColumn::make('fecha')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('lugar')
                    ->label('Lugar')
                    ->searchable()
                    ->limit(25),
                IconColumn::make('es_local')
                    ->label('Local')
                    ->boolean()
                    ->trueIcon('heroicon-o-home')
                    ->falseIcon('heroicon-o-arrow-right-start-on-rectangle')
                    ->trueColor('success')
                    ->falseColor('gray'),
            ])
            ->defaultSort('fecha', 'desc')
            ->filters([
                SelectFilter::make('tipo')
                    ->label('Tipo de Encuentro')
                    ->options([
                        'partido' => 'Partido',
                        'torneo' => 'Torneo',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

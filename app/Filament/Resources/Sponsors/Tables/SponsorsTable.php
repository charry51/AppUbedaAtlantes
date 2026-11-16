<?php

namespace App\Filament\Resources\Sponsors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SponsorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->height(45),
                TextColumn::make('nombre')
                    ->label('Patrocinador')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('nivel')
                    ->label('Nivel')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Oro' => 'warning',
                        'Plata' => 'gray',
                        'Bronce' => 'danger',
                        default => 'info',
                    })
                    ->sortable(),
                TextColumn::make('orden')
                    ->label('Orden')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('enlace')
                    ->label('Web / Enlace')
                    ->limit(25)
                    ->color('primary')
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('orden', 'asc')
            ->filters([
                SelectFilter::make('nivel')
                    ->label('Nivel de Patrocinio')
                    ->options([
                        'Oro' => 'Oro',
                        'Plata' => 'Plata',
                        'Bronce' => 'Bronce',
                        'Colaborador' => 'Colaborador',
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

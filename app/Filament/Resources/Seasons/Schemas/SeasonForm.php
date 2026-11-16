<?php

namespace App\Filament\Resources\Seasons\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SeasonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre de la Temporada')
                    ->placeholder('Ej: Temporada 2025-2026')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('season_id')
                    ->label('Temporada')
                    ->relationship('season', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->label('Nombre del Evento / Álbum')
                    ->placeholder('Ej: Derbi contra Jaén Rugby')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('date')
                    ->label('Fecha del Evento')
                    ->native(false)
                    ->displayFormat('d/m/Y'),
            ]);
    }
}

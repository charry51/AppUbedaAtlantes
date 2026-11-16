<?php

namespace App\Filament\Resources\Games\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tipo')
                    ->label('Tipo de Encuentro')
                    ->options([
                        'partido' => 'Partido',
                        'torneo' => 'Torneo',
                    ])
                    ->default('partido')
                    ->required()
                    ->live(),
                TextInput::make('nombre_torneo')
                    ->label('Nombre del Torneo')
                    ->placeholder('Ej: I Rugby Fest La Loma')
                    ->visible(fn ($get) => $get('tipo') === 'torneo')
                    ->required(fn ($get) => $get('tipo') === 'torneo'),
                TextInput::make('rival')
                    ->label('Equipo Rival')
                    ->placeholder('Ej: Jaén Rugby B')
                    ->visible(fn ($get) => $get('tipo') !== 'torneo')
                    ->required(fn ($get) => $get('tipo') !== 'torneo'),
                FileUpload::make('rival_logo')
                    ->label('Escudo / Logo del Rival')
                    ->disk('public')
                    ->directory('rivales')
                    ->image()
                    ->imageEditor()
                    ->maxSize(2048)
                    ->helperText('Formato JPG o PNG, máx 2MB.'),
                DateTimePicker::make('fecha')
                    ->label('Fecha y Hora')
                    ->required()
                    ->native(false)
                    ->displayFormat('d/m/Y H:i'),
                TextInput::make('lugar')
                    ->label('Lugar del Encuentro')
                    ->placeholder('Ej: Polideportivo Municipal Antonio Cruz Sánchez')
                    ->required(),
                Toggle::make('es_local')
                    ->label('¿Jugamos como local (en casa)?')
                    ->default(true)
                    ->required(),
            ]);
    }
}

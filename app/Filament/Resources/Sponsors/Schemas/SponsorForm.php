<?php

namespace App\Filament\Resources\Sponsors\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SponsorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->label('Nombre del Patrocinador')
                    ->placeholder('Ej: Aceites La Loma')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('logo')
                    ->label('Logo de la Empresa')
                    ->disk('public')
                    ->directory('sponsors')
                    ->image()
                    ->imageEditor()
                    ->maxSize(2048)
                    ->required()
                    ->helperText('Formato recomendado PNG/JPG, máx 2MB.'),
                TextInput::make('enlace')
                    ->label('Sitio Web o Redes Sociales')
                    ->url()
                    ->placeholder('https://...'),
                Select::make('nivel')
                    ->label('Nivel de Patrocinio')
                    ->options([
                        'Oro' => 'Oro (Principal)',
                        'Plata' => 'Plata',
                        'Bronce' => 'Bronce',
                        'Colaborador' => 'Colaborador Institucional',
                    ])
                    ->default('Colaborador')
                    ->required(),
                TextInput::make('orden')
                    ->label('Orden de Prioridad')
                    ->numeric()
                    ->default(0)
                    ->helperText('Menor número se muestra antes.'),
            ]);
    }
}

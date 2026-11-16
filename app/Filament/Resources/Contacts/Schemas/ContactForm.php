<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre del Recluta')
                    ->disabled(),
                TextInput::make('phone')
                    ->label('Teléfono / WhatsApp')
                    ->tel()
                    ->disabled(),
                TextInput::make('age')
                    ->label('Edad')
                    ->numeric()
                    ->disabled(),
                Select::make('team_interest')
                    ->label('Interés de Equipo')
                    ->options([
                        'Senior Masculino' => 'Senior Masculino',
                        'Senior Femenino' => 'Senior Femenino',
                        'Escuela / Inferiores' => 'Escuela / Inferiores',
                        'General' => 'General / Información',
                    ])
                    ->disabled(),
                Toggle::make('has_experience')
                    ->label('¿Tiene experiencia previa en rugby?')
                    ->disabled(),
                DateTimePicker::make('created_at')
                    ->label('Fecha de Recepción')
                    ->displayFormat('d/m/Y H:i')
                    ->disabled(),
                Textarea::make('message')
                    ->label('Mensaje del Recluta')
                    ->rows(5)
                    ->columnSpanFull()
                    ->disabled(),
            ]);
    }
}

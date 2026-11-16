<?php

namespace App\Filament\Resources\Photos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->label('Evento / Álbum')
                    ->relationship('event', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                FileUpload::make('image_path')
                    ->label('Fotografía')
                    ->disk('public')
                    ->directory('galeria')
                    ->image()
                    ->imageEditor()
                    ->maxSize(4096)
                    ->required()
                    ->helperText('Sube la foto para el álbum (máx 4MB).'),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título de la Noticia / Crónica')
                    ->placeholder('Ej: Gran victoria de los Atlantes en el derbi')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Foto de Portada')
                    ->disk('public')
                    ->directory('blog')
                    ->image()
                    ->imageEditor()
                    ->maxSize(2048)
                    ->required()
                    ->helperText('Imagen destacada para el muro del Blog (máx 2MB).')
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('Texto de la Crónica')
                    ->placeholder('Escribe aquí el contenido de la publicación...')
                    ->rows(10)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Contacts\Tables;

use App\Models\Contact;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function getWhatsAppAction(): Action
    {
        return Action::make('whatsapp')
            ->label('Responder WhatsApp')
            ->icon('heroicon-o-chat-bubble-left-ellipsis')
            ->color('success')
            ->visible(fn (?Contact $record): bool => filled($record?->phone))
            ->url(function (Contact $record): string {
                $phone = preg_replace('/\D+/', '', $record->phone ?? '');
                if (strlen($phone) === 9) {
                    $phone = '34' . $phone;
                }
                $team = $record->team_interest ?: 'el equipo';
                $message = "Hola {$record->name}, te escribimos desde el Úbeda Atlantes Rugby Club respecto a tu consulta sobre {$team}.";

                return "https://wa.me/{$phone}?text=" . rawurlencode($message);
            })
            ->openUrlInNewTab();
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre Recluta')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Teléfono copiado al portapapeles'),
                TextColumn::make('team_interest')
                    ->label('Equipo / Sección')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Senior Masculino' => 'danger',
                        'Senior Femenino' => 'warning',
                        'Escuela / Inferiores' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('age')
                    ->label('Edad')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('has_experience')
                    ->label('Experiencia')
                    ->boolean(),
                TextColumn::make('message')
                    ->label('Mensaje')
                    ->limit(35)
                    ->tooltip(fn ($record): ?string => $record->message),
                TextColumn::make('created_at')
                    ->label('Recibido')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('team_interest')
                    ->label('Filtrar por Equipo')
                    ->options([
                        'Senior Masculino' => 'Senior Masculino',
                        'Senior Femenino' => 'Senior Femenino',
                        'Escuela / Inferiores' => 'Escuela / Inferiores',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->extraModalFooterActions([
                        static::getWhatsAppAction(),
                    ]),
                static::getWhatsAppAction(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

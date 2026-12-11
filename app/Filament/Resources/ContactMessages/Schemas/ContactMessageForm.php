<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->disabled(),
                TextInput::make('email')
                    ->label('Email')
                    ->disabled(),
                TextInput::make('subject')
                    ->label('Subjek')
                    ->disabled(),
                Textarea::make('message')
                    ->label('Pesan')
                    ->disabled(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'unread' => 'Belum dibaca',
                        'read' => 'Sudah dibaca',
                        'replied' => 'Sudah dibalas',
                    ])
                    ->required(),
            ]);
    }
}

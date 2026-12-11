<?php

namespace App\Filament\Resources\Speakers\Schemas;

use Filament\Schemas\Schema;

class SpeakerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Nama Pembicara')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('profession_en')->label('Profesi (EN)'),
                \Filament\Forms\Components\TextInput::make('profession_id')->label('Profesi (ID)'),
                \Filament\Forms\Components\TextInput::make('institution')
                    ->label('Institusi'),
                \Filament\Forms\Components\Textarea::make('biography_en')->label('Biografi (EN)'),
                \Filament\Forms\Components\Textarea::make('biography_id')->label('Biografi (ID)'),
                \Filament\Forms\Components\FileUpload::make('photo')
                    ->label('Foto'),

            ]);
    }
}


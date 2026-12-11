<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                \Filament\Forms\Components\TextInput::make('title_en')->required()->label('Judul (EN)'),
                \Filament\Forms\Components\TextInput::make('title_id')->label('Judul (ID)'),
                \Filament\Forms\Components\Select::make('media_type')
                    ->label('Tipe Media')
                    ->options(['image' => 'Gambar', 'video' => 'Video'])
                    ->required(),
                \Filament\Forms\Components\TextInput::make('media_url')->required()->label('URL Media'),
                \Filament\Forms\Components\Textarea::make('description_en')->label('Deskripsi (EN)'),
                \Filament\Forms\Components\Textarea::make('description_id')->label('Deskripsi (ID)'),

            ]);
    }
}


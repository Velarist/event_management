<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('title_en')
                    ->label('Judul (EN)')
                    ->required(),

                \Filament\Forms\Components\TextInput::make('title_id')
                    ->label('Judul (ID)')
                    ->required(),

                \Filament\Forms\Components\TextInput::make('location')
                    ->label('Lokasi')
                    ->required(),

                \Filament\Forms\Components\TextInput::make('venue_en')
                    ->label('Venue (EN)'),

                \Filament\Forms\Components\TextInput::make('venue_id')
                    ->label('Venue (ID)'),

                \Filament\Forms\Components\Textarea::make('location_address')
                    ->label('Alamat Lengkap Venue')
                    ->rows(3),

                \Filament\Forms\Components\TextInput::make('location_map_url')
                    ->label('Link Google Maps')
                    ->url(),

                \Filament\Forms\Components\FileUpload::make('guidebook_file')
                    ->label('Buku Panduan / Rundown (PDF)')
                    ->directory('events/guidebooks')
                    ->preserveFilenames()
                    ->acceptedFileTypes(['application/pdf']),

                \Filament\Forms\Components\Textarea::make('description_en')
                    ->label('Deskripsi (EN)')
                    ->rows(4),

                \Filament\Forms\Components\Textarea::make('description_id')
                    ->label('Deskripsi (ID)')
                    ->rows(4),

                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Tanggal Mulai')
                    ->required(),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('Tanggal Selesai')
                    ->required(),

                \Filament\Forms\Components\Toggle::make('is_published')
                    ->label('Dipublikasikan')
                    ->default(true),
            ]);
    }
}


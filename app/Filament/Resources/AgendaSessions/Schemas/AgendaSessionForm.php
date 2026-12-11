<?php

namespace App\Filament\Resources\AgendaSessions\Schemas;

use Filament\Schemas\Schema;

class AgendaSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('event_id')
                    ->relationship('event', 'name_en')
                    ->label('Event')
                    ->searchable()
                    ->preload()
                    ->required(),

                \Filament\Forms\Components\TextInput::make('title_en')
                    ->label('Judul (EN)')
                    ->required(),

                \Filament\Forms\Components\TextInput::make('title_id')
                    ->label('Judul (ID)')
                    ->required(),

                \Filament\Forms\Components\Textarea::make('description_en')
                    ->label('Deskripsi (EN)')
                    ->rows(4),

                \Filament\Forms\Components\Textarea::make('description_id')
                    ->label('Deskripsi (ID)')
                    ->rows(4),

                \Filament\Forms\Components\DatePicker::make('session_date')
                    ->label('Tanggal Sesi')
                    ->required(),

                \Filament\Forms\Components\TimePicker::make('start_time')
                    ->label('Waktu Mulai')
                    ->required(),

                \Filament\Forms\Components\TimePicker::make('end_time')
                    ->label('Waktu Selesai')
                    ->required(),

                \Filament\Forms\Components\TextInput::make('location')
                    ->label('Lokasi')
                    ->nullable(),

                \Filament\Forms\Components\TextInput::make('track_group')
                    ->label('Grup Track Paralel')
                    ->placeholder('track-1'),

                \Filament\Forms\Components\TextInput::make('capacity')
                    ->label('Kapasitas Track')
                    ->numeric()
                    ->minValue(1),

                \Filament\Forms\Components\FileUpload::make('material_file')
                    ->label('Materi Presentasi')
                    ->directory('agenda/materials')
                    ->preserveFilenames()
                    ->acceptedFileTypes(['application/pdf', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation']),
            ]);
    }
}


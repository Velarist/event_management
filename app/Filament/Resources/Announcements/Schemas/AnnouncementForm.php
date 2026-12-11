<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('event_id')
                ->relationship('event', 'name_en')
                ->label('Event (opsional)')
                ->searchable()
                ->preload(),
            TextInput::make('title')->label('Judul')->required()->maxLength(255),
            RichEditor::make('body')->label('Isi Pengumuman')->required()->columnSpanFull(),
            Toggle::make('is_pinned')->label('Sematkan di atas')->default(false),
            DateTimePicker::make('published_at')->label('Tayang pada')->seconds(false),
        ]);
    }
}

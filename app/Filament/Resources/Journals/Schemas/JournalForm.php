<?php

namespace App\Filament\Resources\Journals\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class JournalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->label('Judul'),
                TextInput::make('edition')->label('Edisi'),
                TextInput::make('slug')->required()->label('Slug')->unique(ignoreRecord: true),
                TextInput::make('author')->label('Penulis'),
                DatePicker::make('published_at')->label('Tanggal Terbit'),
                Textarea::make('summary')->rows(5)->label('Ringkasan'),
                FileUpload::make('cover_image')->label('Cover')->directory('journals/covers')->preserveFilenames()->image(),
                FileUpload::make('pdf_file')->label('PDF')->directory('journals/pdfs')->preserveFilenames()->acceptedFileTypes(['application/pdf']),
                Toggle::make('is_published')->label('Dipublikasikan')->default(true),
            ]);
    }
}

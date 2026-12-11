<?php

namespace App\Filament\Resources\Sponsors\Schemas;

use Filament\Schemas\Schema;

class SponsorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Nama Sponsor')
                    ->required()
                    ->maxLength(255),

                \Filament\Forms\Components\Select::make('level')
                    ->label('Level')
                    ->options([
                        'platinum' => 'Platinum',
                        'gold' => 'Gold',
                        'silver' => 'Silver',
                        'bronze' => 'Bronze',
                        'partner' => 'Partner',
                        'media' => 'Media',
                    ])
                    ->default('partner')
                    ->required(),

                \Filament\Forms\Components\FileUpload::make('logo')
                    ->label('Logo')
                    ->image()
                    ->directory('sponsor')
                    ->imageEditor()
                    ->required(false),

                \Filament\Forms\Components\TextInput::make('website')
                    ->label('Website')
                    ->url()
                    ->maxLength(255)
                    ->prefixIcon('heroicon-o-globe-alt'),

                \Filament\Forms\Components\Select::make('event_id')
                    ->relationship('event', 'name_en')
                    ->searchable()
                    ->preload()
                    ->label('Event (opsional)')
                    ->helperText('Kosongkan jika sponsor berlaku untuk semua event.'),
            ]);
    }
}

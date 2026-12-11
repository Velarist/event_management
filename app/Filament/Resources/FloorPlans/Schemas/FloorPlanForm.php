<?php

namespace App\Filament\Resources\FloorPlans\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FloorPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('floor-plans')
                    ->visibility('public')
                    ->required(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}

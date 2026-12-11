<?php

namespace App\Filament\Resources\Speakers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class SpeakersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->limit(24)
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('profession_en')
                    ->label('Profession (EN)')
                    ->limit(30),
                \Filament\Tables\Columns\TextColumn::make('institution')
                    ->label('Institusi')
                    ->limit(30),

            ])
            ->filters([
                
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}


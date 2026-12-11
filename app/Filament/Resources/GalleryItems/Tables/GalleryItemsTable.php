<?php

namespace App\Filament\Resources\GalleryItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class GalleryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->limit(28)
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('media_type')
                    ->label('Tipe Media')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'image' => 'Gambar',
                        'video' => 'Video',
                        'file' => 'File',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'image' => 'success',
                        'video' => 'info',
                        'file' => 'warning',
                        default => 'secondary',
                    }),
                \Filament\Tables\Columns\TextColumn::make('media_url')
                    ->label('Media URL')
                    ->limit(40),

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


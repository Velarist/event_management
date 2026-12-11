<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->limit(28)
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('title_id')
                    ->label('Title (ID)')
                    ->limit(28)
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\IconColumn::make('is_published')
                    ->label('Publikasi')
                    ->boolean(),

                \Filament\Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'published' => 'Published',
                        'draft' => 'Draft',
                    ]),
            ])
            ->defaultSort('start_date', 'desc')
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


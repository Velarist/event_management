<?php

namespace App\Filament\Resources\AgendaSessions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AgendaSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->limit(30)
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('title_id')
                    ->label('Title (ID)')
                    ->limit(30)
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('event.name_en')
                    ->label('Event')
                    ->limit(24)
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('session_date')
                    ->date()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('start_time')
                    ->time('H:i')
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('end_time')
                    ->time('H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_id')
                    ->relationship('event', 'name_en')
                    ->label('Event'),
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
<?php

namespace App\Filament\Resources\Sponsors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class SponsorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('logo')
                    ->label('')
                    ->circular()
                    ->size(40),

                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Nama Sponsor')
                    ->limit(24)
                    ->searchable()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'platinum' => 'Platinum',
                        'gold' => 'Gold',
                        'silver' => 'Silver',
                        'bronze' => 'Bronze',
                        'partner' => 'Partner',
                        'media' => 'Media',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'platinum' => 'gray',
                        'gold' => 'warning',
                        'silver' => 'info',
                        'bronze' => 'danger',
                        'partner' => 'primary',
                        'media' => 'success',
                        default => 'secondary',
                    }),

                \Filament\Tables\Columns\TextColumn::make('website')
                    ->label('Website')
                    ->limit(30)
                    ->url(fn ($record) => $record->website)
                    ->openUrlInNewTab(),

                \Filament\Tables\Columns\TextColumn::make('event.name_en')
                    ->label('Event')
                    ->limit(24)
                    ->placeholder('Semua Event')
                    ->sortable(),
            ])
            ->defaultSort('name')
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('level')
                    ->options([
                        'platinum' => 'Platinum',
                        'gold' => 'Gold',
                        'silver' => 'Silver',
                        'bronze' => 'Bronze',
                        'partner' => 'Partner',
                        'media' => 'Media',
                    ]),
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

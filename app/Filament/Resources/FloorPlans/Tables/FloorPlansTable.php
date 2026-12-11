<?php

namespace App\Filament\Resources\FloorPlans\Tables;

use App\Models\Event;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FloorPlansTable
{
    public static function configure(Table $table): Table
    {
        $expoEventId = Event::where('slug', 'expo')->value('id');

        return $table
            ->query(
                Registration::query()
                    ->where('registration_type', 'exhibitor')
                    ->where('event_id', $expoEventId)
                    ->whereRaw('(booth_number IS NOT NULL OR booth_numbers IS NOT NULL)')
            )
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->emptyStateHeading('Belum ada booking booth')
            ->emptyStateDescription('Registrasi exhibitor yang sudah memilih booth akan muncul di sini untuk proses approval.')
            ->columns([
                TextColumn::make('company_name')
                    ->label('Company / Brand')
                    ->limit(24)
                    ->searchable(['company_name', 'name'])
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Exhibitor')
                    ->limit(24)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('booth_numbers')
                    ->label('Booth Terpilih')
                    ->limit(18)
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : ($state ?: '-'))
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status Approval')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu Approval',
                        'verified' => 'Terverifikasi',
                        'confirmed' => 'Disetujui / Sudah Bayar',
                        'cancelled' => 'Ditolak',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'verified' => 'info',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        default => 'secondary',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')->label('Email')->limit(28)->searchable(),
                TextColumn::make('created_at')
                    ->label('Waktu Booking')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Approval')
                    ->options([
                        'pending' => 'Menunggu Approval',
                        'verified' => 'Terverifikasi',
                        'confirmed' => 'Disetujui / Sudah Bayar',
                        'cancelled' => 'Ditolak',
                    ]),
            ])
            ->recordActions([
                Action::make('approve_booth')
                    ->label('Approve Booking')
                    ->visible(fn (Registration $record): bool => $record->status !== 'confirmed' && $record->status !== 'cancelled')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(fn (Registration $record) => $record->update(['status' => 'confirmed'])),
                Action::make('reject_booth')
                    ->label('Reject Booking')
                    ->visible(fn (Registration $record): bool => $record->status !== 'cancelled' && $record->status !== 'confirmed')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak booking booth?')
                    ->modalDescription('Booth akan kembali tersedia dan status booking akan diubah menjadi ditolak.')
                    ->action(fn (Registration $record) => $record->update([
                        'status' => 'cancelled',
                        'booth_number' => null,
                        'booth_numbers' => null,
                    ])),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}

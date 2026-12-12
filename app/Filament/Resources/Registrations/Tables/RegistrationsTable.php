<?php

namespace App\Filament\Resources\Registrations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\BulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Registration;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('registration_code')->searchable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('event.name_en')->label('Event')->searchable()->sortable(),
                TextColumn::make('registration_type')->searchable()->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu Verifikasi',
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
                    ->searchable(),
                TextColumn::make('checked_in_at')
                    ->label('Check-in')
                    ->dateTime()
                    ->placeholder('Belum check-in')
                    ->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_id')
                    ->relationship('event', 'name_en')
                    ->label('Event'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'verified' => 'Terverifikasi',
                        'confirmed' => 'Disetujui / Sudah Bayar',
                        'cancelled' => 'Ditolak',
                    ]),
                SelectFilter::make('registration_type')
                    ->options([
                        'participant' => 'Exhibitor (data lama)',
                        'visitor' => 'Visitor',
                        'exhibitor' => 'Exhibitor',
                        'sponsor' => 'Sponsor',
                        'media' => 'Media',
                    ]),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->headerActions([
                Action::make('validate_qr')
                    ->label('Validate QR')
                    ->icon('heroicon-o-qr-code')
                    ->schema([
                        TextInput::make('code')
                            ->label('QR Code / Registration Code')
                            ->required()
                            ->autofocus(),
                    ])
                    ->action(function (array $data): void {
                        $payload = strtoupper(trim($data['code']));
                        $registration = Registration::findByQrPayload($payload);

                        if (! $registration) {
                            Notification::make()
                                ->title('Registration not found')
                                ->body('The QR code or registration code is invalid.')
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($registration->status === 'cancelled') {
                            Notification::make()
                                ->title('Registration cancelled')
                                ->body("{$registration->name}'s registration has been cancelled.")
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($registration->event?->slug === 'expo' && $registration->status !== 'confirmed') {
                            Notification::make()
                                ->title('Expo registration not confirmed')
                                ->body("{$registration->name}'s Expo payment has not been confirmed.")
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($registration->isCheckedIn()) {
                            Notification::make()
                                ->title('Already checked in')
                                ->body("{$registration->name} checked in at {$registration->checked_in_at->format('d M Y, H:i')}.")
                                ->warning()
                                ->send();

                            return;
                        }

                        $registration->markCheckedIn(request()->user()?->id);

                        Notification::make()
                            ->title('Check-in successful')
                            ->body("{$registration->name} has been checked in.")
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),

                    BulkAction::make('export')
                        ->label('Export CSV')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            return \Maatwebsite\Excel\Facades\Excel::download(
                                new \App\Exports\RegistrationsExport($records->pluck('id')->toArray()),
                                'registrations.xlsx'
                            );
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}

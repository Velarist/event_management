<?php

namespace App\Filament\Resources\Registrations\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->relationship('event', 'name_en')
                    ->required(),
                TextInput::make('registration_code')->disabled(),
                TextInput::make('qr_code')
                    ->label('QR Code Payload')
                    ->disabled()
                    ->visibleOn('edit'),
                TextInput::make('name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone')->required(),
                Select::make('status')
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'verified' => 'Terverifikasi',
                        'confirmed' => 'Disetujui / Sudah Bayar',
                        'cancelled' => 'Ditolak',
                    ])
                    ->helperText('Menunggu Verifikasi = baru daftar, Terverifikasi = email sudah diverifikasi, Disetujui / Sudah Bayar = booth sudah dibayar dan disetujui admin, Ditolak = booking ditolak dan booth kembali tersedia.')
                    ->required(),
            ]);
    }
}

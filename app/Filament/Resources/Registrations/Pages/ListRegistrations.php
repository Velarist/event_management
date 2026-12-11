<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Filament\Resources\Registrations\RegistrationResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRegistrations extends ListRecords
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('printAllPdf')
                ->label('Cetak PDF Semua')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->outlined()
                ->url(fn () => route('admin.registrations.report', ['eventSlug' => 'all']))
                ->openUrlInNewTab(),
            Action::make('exportAllExcel')
                ->label('Export Excel Semua')
                ->icon('heroicon-o-table-cells')
                ->color('gray')
                ->outlined()
                ->url(fn () => route('admin.registrations.export', ['eventSlug' => 'all']))
                ->openUrlInNewTab(),
            CreateAction::make()
                ->label('Tambah Baru')
                ->color('gray')
                ->outlined(),
        ];
    }
}

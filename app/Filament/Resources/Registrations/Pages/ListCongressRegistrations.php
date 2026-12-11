<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Filament\Resources\CongressRegistrations\CongressRegistrationResource;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCongressRegistrations extends ListRecords
{
    protected static string $resource = CongressRegistrationResource::class;

    public function getTitle(): string
    {
        return 'Registrasi Pengunjung';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('printPdf')
                ->label('Cetak PDF')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->outlined()
                ->url(fn () => route('admin.registrations.report', ['eventSlug' => 'expo']))
                ->openUrlInNewTab(),
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('gray')
                ->outlined()
                ->url(fn () => route('admin.registrations.export', ['eventSlug' => 'expo']))
                ->openUrlInNewTab(),
            CreateAction::make()
                ->label('Tambah Baru')
                ->color('gray')
                ->outlined(),
        ];
    }

    protected function getTableQuery(): Builder
    {
        return Registration::query()
            ->with('event')
            ->where('registration_type', 'participant')
            ->whereHas('event', fn ($query) => $query->where('slug', 'expo'));
    }
}

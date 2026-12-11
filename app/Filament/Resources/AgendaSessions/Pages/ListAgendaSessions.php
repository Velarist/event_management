<?php

namespace App\Filament\Resources\AgendaSessions\Pages;

use App\Filament\Resources\AgendaSessions\AgendaSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAgendaSessions extends ListRecords
{
    protected static string $resource = AgendaSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Baru')
                ->color('gray')
                ->outlined(),
        ];
    }
}

<?php

namespace App\Filament\Resources\AgendaSessions\Pages;

use App\Filament\Resources\AgendaSessions\AgendaSessionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAgendaSession extends EditRecord
{
    protected static string $resource = AgendaSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\AgendaSessions;

use App\Filament\Resources\AgendaSessions\Pages\CreateAgendaSession;
use App\Filament\Resources\AgendaSessions\Pages\EditAgendaSession;
use App\Filament\Resources\AgendaSessions\Pages\ListAgendaSessions;
use App\Filament\Resources\AgendaSessions\Schemas\AgendaSessionForm;
use App\Filament\Resources\AgendaSessions\Tables\AgendaSessionsTable;
use App\Models\AgendaSession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AgendaSessionResource extends Resource
{
    protected static ?string $model = AgendaSession::class;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Schedule';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AgendaSessionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AgendaSessionsTable::configure($table);
    }

    public static function canViewAny(): bool { return auth()->user()->hasRole('admin'); }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAgendaSessions::route('/'),
            'create' => CreateAgendaSession::route('/create'),
            'edit' => EditAgendaSession::route('/{record}/edit'),
        ];
    }
}


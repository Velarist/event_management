<?php

namespace App\Filament\Resources\FloorPlans;

use App\Filament\Resources\FloorPlans\Pages\ListFloorPlans;
use App\Filament\Resources\FloorPlans\Pages\EditFloorPlan;
use App\Filament\Resources\FloorPlans\Tables\FloorPlansTable;
use App\Filament\Resources\Registrations\Schemas\RegistrationForm;
use App\Models\Registration;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class FloorPlanResource extends Resource
{
    protected static ?string $model = Registration::class;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Floor Plan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return $user instanceof \App\Models\User && $user->hasRole('admin');
    }

    public static function form(Schema $schema): Schema
    {
        return RegistrationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FloorPlansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFloorPlans::route('/'),
            'edit' => EditFloorPlan::route('/{record}/edit'),
        ];
    }
}

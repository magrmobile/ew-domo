<?php

namespace App\Filament\Resources\Stops;

use App\Filament\Resources\Stops\Pages\CreateStop;
use App\Filament\Resources\Stops\Pages\EditStop;
use App\Filament\Resources\Stops\Pages\ListStops;
use App\Filament\Resources\Stops\Schemas\StopForm;
use App\Filament\Resources\Stops\Tables\StopsTable;
use App\Models\Stop;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StopResource extends Resource
{
    protected static ?string $model = Stop::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::HandRaised;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $modelLabel = 'Paro';

    public static function form(Schema $schema): Schema
    {
        return StopForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StopsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if (! $user) {
            return $query;
        }

        if ($user->hasRole('supervisor')) {
            $operatorIds = $user->operators()->pluck('id');

            if ($user->hasRole('operator')) {
                $operatorIds->push($user->id);
            }

            return $query->whereIn('operator_id', $operatorIds->unique());
        }

        if ($user->hasRole('operator')) {
            return $query->where('operator_id', $user->id);
        }

        return $query;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStops::route('/'),
            'create' => CreateStop::route('/create'),
            'edit' => EditStop::route('/{record}/edit'),
        ];
    }
}

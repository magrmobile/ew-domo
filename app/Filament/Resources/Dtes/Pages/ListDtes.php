<?php

namespace App\Filament\Resources\Dtes\Pages;

use App\Filament\Resources\Dtes\DteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDtes extends ListRecords
{
    protected static string $resource = DteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

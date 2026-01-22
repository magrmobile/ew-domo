<?php

namespace App\Filament\Resources\Dtes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_id')
                    ->required()
                    ->numeric(),
                TextInput::make('numeroControl')
                    ->required(),
                TextInput::make('codigoGeneracion')
                    ->required(),
                TextInput::make('json_dte')
                    ->required(),
                TextInput::make('created_by')
                    ->required()
                    ->numeric(),
                Toggle::make('signed')
                    ->required(),
                DateTimePicker::make('signed_date'),
                Textarea::make('sign')
                    ->columnSpanFull(),
                Toggle::make('received')
                    ->required(),
                DateTimePicker::make('received_date'),
                Textarea::make('stamp')
                    ->columnSpanFull(),
                TextInput::make('file_csv'),
                TextInput::make('signed_by')
                    ->numeric(),
                TextInput::make('received_by')
                    ->numeric(),
                Toggle::make('invalidate')
                    ->required(),
                DateTimePicker::make('invalidate_date'),
                Textarea::make('invalidate_stamp')
                    ->columnSpanFull(),
                TextInput::make('invalidate_by')
                    ->numeric(),
                TextInput::make('tipoDte'),
            ]);
    }
}

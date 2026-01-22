<?php

namespace App\Filament\Resources\Stops\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StopsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('machine.machine_name')
                    ->label('Maquina')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('operator.username')
                    ->label('Operador')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('product.product_name')
                    ->label('Producto')
                    ->sortable()
                    ->searchable(),
                ColorColumn::make('color.hex_code')
                    ->label('Color')
                    ->sortable(),
                TextColumn::make('code.description')
                    ->label('Codigo Paro')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('conversion.description')
                    ->label('Conversion')
                    ->sortable(),
                TextColumn::make('quantity')
                    ->label('Cantidad')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('meters')
                    ->label('Metros')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('stop_datetime_start')
                    ->label('Inicio de Paro')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('stop_datetime_end')
                    ->label('Fin de Paro')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

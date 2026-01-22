<?php

namespace App\Filament\Resources\Rounds\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RoundsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.username')
                    ->label('Creado Por')
                    ->sortable(),
                TextColumn::make('machine.machine_name')
                    ->label('Maquina')
                    ->sortable(),
                IconColumn::make('shift')
                    ->label('Turno')
                    ->icon(fn (string $state): Heroicon => match ($state) {
                        'D' => Heroicon::Sun,
                        'N' => Heroicon::Moon
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'D' => 'warning',
                        'N' => 'gray'
                    }),
                TextColumn::make('warehouse')
                    ->label('Nave')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'CU' => 'warning',
                        'AL' => 'gray'
                    }),
                TextColumn::make('produced_meters')
                    ->label('Metros')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('production_speed')
                    ->label('Velocidad')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('product.product_name')
                    ->label('Producto')
                    ->sortable(),
                TextColumn::make('hour')
                    ->label('Hora')
                    ->time()
                    ->sortable(),
                TextColumn::make('round_date')
                    ->label('Fecha')
                    ->date()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('code.description')
                    ->label('Codigo')
                    ->sortable(),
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

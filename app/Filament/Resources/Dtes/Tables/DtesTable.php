<?php

namespace App\Filament\Resources\Dtes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DtesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.nombre')
                    ->label('Cliente')
                    ->numeric()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('numeroControl')
                    ->label('Numero de Control')
                    ->searchable(),
                TextColumn::make('codigoGeneracion')
                    ->label('Codigo de Generacion')
                    ->searchable(),
                IconColumn::make('signed')
                    ->label('Firmado')
                    ->boolean(),
                TextColumn::make('signed_date')
                    ->label('Fecha de Firma')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                IconColumn::make('received')
                    ->label('Enviado')
                    ->boolean(),
                TextColumn::make('received_date')
                    ->label('Fecha de Envio')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Fecha de Creacion')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('file_csv')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                IconColumn::make('invalidate')
                    ->label('Anulado')
                    ->boolean(),
                TextColumn::make('invalidate_date')
                    ->label('Fecha de Anulacion')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('invalidate_by')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tipoDocumento.abrv')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

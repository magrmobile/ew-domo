<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nit')
                    ->searchable(),
                TextColumn::make('nrc')
                    ->searchable(),
                TextColumn::make('nombre')
                    ->searchable(),
                TextColumn::make('codActividad')
                    ->searchable(),
                TextColumn::make('nombreComercial')
                    ->searchable(),
                TextColumn::make('tipoEstablecimiento')
                    ->searchable(),
                TextColumn::make('departamento')
                    ->searchable(),
                TextColumn::make('municipio')
                    ->searchable(),
                TextColumn::make('complemento')
                    ->searchable(),
                TextColumn::make('codPais')
                    ->searchable(),
                TextColumn::make('codDomiciliado')
                    ->searchable(),
                TextColumn::make('codigoMH')
                    ->searchable(),
                TextColumn::make('puntoVentaMH')
                    ->searchable(),
                TextColumn::make('bienTitulo')
                    ->searchable(),
                TextColumn::make('tipoPersona')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('telefono')
                    ->searchable(),
                TextColumn::make('correo')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('category_id')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('retencion')
                    ->boolean(),
                TextColumn::make('nombre_contacto')
                    ->searchable(),
                TextColumn::make('tipodoc_contacto')
                    ->searchable(),
                TextColumn::make('numdoc_contacto')
                    ->searchable(),
                TextColumn::make('created_by')
                    ->numeric()
                    ->sortable(),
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

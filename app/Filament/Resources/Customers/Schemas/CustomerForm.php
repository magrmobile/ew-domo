<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nit')
                    ->required(),
                TextInput::make('nrc'),
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('codActividad'),
                TextInput::make('nombreComercial')
                    ->required(),
                TextInput::make('tipoEstablecimiento'),
                TextInput::make('departamento'),
                TextInput::make('municipio'),
                TextInput::make('complemento'),
                TextInput::make('codPais')
                    ->required(),
                TextInput::make('codDomiciliado'),
                TextInput::make('codigoMH'),
                TextInput::make('puntoVentaMH'),
                TextInput::make('bienTitulo'),
                TextInput::make('tipoPersona')
                    ->numeric(),
                TextInput::make('telefono')
                    ->tel(),
                TextInput::make('correo'),
                TextInput::make('category_id')
                    ->numeric(),
                Toggle::make('retencion')
                    ->required(),
                TextInput::make('nombre_contacto'),
                TextInput::make('tipodoc_contacto'),
                TextInput::make('numdoc_contacto'),
                TextInput::make('created_by')
                    ->numeric(),
            ]);
    }
}

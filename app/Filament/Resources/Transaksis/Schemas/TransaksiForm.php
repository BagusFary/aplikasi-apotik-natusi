<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransaksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('no_struk')
                    ->required(),
                DateTimePicker::make('tanggal_transaksi')
                    ->required(),
                TextInput::make('total_bayar')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

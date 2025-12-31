<?php

namespace App\Filament\Resources\Obats\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('transaksi.no_struk')
                    ->label('No Struk')
                    ->searchable(),
                TextColumn::make('transaksi.tanggal_transaksi')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i'),
                TextColumn::make('qty')
                    ->label('Jumlah Beli'),
                TextColumn::make('subtotal')
                    ->money('IDR')
                    ->label('Total Harga'),
            ]);
    }
}

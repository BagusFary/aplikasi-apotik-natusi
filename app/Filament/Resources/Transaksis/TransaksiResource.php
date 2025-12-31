<?php

namespace App\Filament\Resources\Transaksis;

use BackedEnum;
use Carbon\Carbon;
use App\Models\Obat;
use App\Models\Transaksi;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Filament\Resources\Transaksis\Pages\EditTransaksi;
use App\Filament\Resources\Transaksis\Pages\ViewTransaksi;
use App\Filament\Resources\Transaksis\Pages\ListTransaksis;
use App\Filament\Resources\Transaksis\Pages\CreateTransaksi;
use App\Filament\Resources\Transaksis\Schemas\TransaksiForm;
use App\Filament\Resources\Transaksis\Tables\TransaksisTable;
use App\Filament\Resources\Transaksis\Schemas\TransaksiInfolist;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Banknotes;

    protected static ?string $recordTitleAttribute = 'Transaksi';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('no_struk')
                ->default('TRX-' . time())
                ->readOnly(),
            DateTimePicker::make('tanggal_transaksi')
                ->native(false)
                ->default(Carbon::now()),

            Repeater::make('details')
                ->relationship()
                ->schema([
                    Select::make('obat_id')
                        ->relationship('obat', 'nama_obat')
                        ->searchable()
                        ->required()
                        ->live() 
                        ->afterStateUpdated(function ($state, Set $set) {
                            $harga = Obat::find($state)?->harga ?? 0;
                            $set('harga_satuan', $harga);
                        }),

                    TextInput::make('harga_satuan')
                        ->disabled()
                        ->dehydrated()
                        ->numeric(),

                    TextInput::make('qty')
                        ->numeric()
                        ->default(1)
                        ->live() 
                        ->afterStateUpdated(function ($state, Get $get, Set $set) {
                            $set('subtotal', $state * $get('harga_satuan'));
                        }),

                    TextInput::make('subtotal')
                        ->disabled()
                        ->dehydrated(),
                ])
                ->columns(4) 
                ->live()
                ->afterStateUpdated(function (Get $get, Set $set) {
                    $total = collect($get('details'))->sum('subtotal');
                    $set('total_bayar', $total);
                }),

            TextInput::make('total_bayar')
                ->disabled()
                ->dehydrated()
                ->prefix('Rp'),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TransaksiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TransaksisTable::configure($table)
            ->recordActions([
                ...($table->getRecordActions() ?? []),
                Action::make('cetak_struk')
                    ->label('Cetak Struk')
                    ->icon(Heroicon::Printer)
                    ->color('success')
                    ->url(function(Transaksi $record){
                        return route('struk.cetak', $record);
                    })
                    ->openUrlInNewTab()
            ]);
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
            'index' => ListTransaksis::route('/'),
            'create' => CreateTransaksi::route('/create'),
            'view' => ViewTransaksi::route('/{record}'),
            'edit' => EditTransaksi::route('/{record}/edit'),
        ];
    }
}

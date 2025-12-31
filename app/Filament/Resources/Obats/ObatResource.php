<?php

namespace App\Filament\Resources\Obats;

use App\Filament\Resources\Obats\Pages\CreateObat;
use App\Filament\Resources\Obats\Pages\EditObat;
use App\Filament\Resources\Obats\Pages\ListObats;
use App\Filament\Resources\Obats\Pages\ViewObat;
use App\Filament\Resources\Obats\RelationManagers\DetailsRelationManager;
use App\Filament\Resources\Obats\Schemas\ObatForm;
use App\Filament\Resources\Obats\Schemas\ObatInfolist;
use App\Filament\Resources\Obats\Tables\ObatsTable;
use App\Models\Obat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ObatResource extends Resource
{
    protected static ?string $model = Obat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArchiveBox;

    protected static ?string $recordTitleAttribute = 'Obat';

    public static function form(Schema $schema): Schema
    {
        return ObatForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ObatInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_obat')->searchable(),
                TextColumn::make('stok')
                    ->sortable()
                    ->color(fn(int $state): string => $state < 10 ? 'danger' : 'success')
                    ->label('Sisa Stok'),
                TextColumn::make('details_sum_qty')
                    ->sum('details', 'qty')
                    ->label('Total Terjual')
                    ->default('Belum terjual')
            ]);
    }

    public static function getRelations(): array
    {
        return [
            DetailsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListObats::route('/'),
            'create' => CreateObat::route('/create'),
            'view' => ViewObat::route('/{record}'),
            'edit' => EditObat::route('/{record}/edit'),
        ];
    }
}

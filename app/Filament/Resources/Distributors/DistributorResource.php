<?php

namespace App\Filament\Resources\Distributors;

use BackedEnum;
use Filament\Tables\Table;
use App\Models\Distributor;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Dotswan\MapPicker\Fields\Map;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Utilities\Set;
use App\Filament\Resources\Distributors\Pages\EditDistributor;
use App\Filament\Resources\Distributors\Pages\ViewDistributor;
use App\Filament\Resources\Distributors\Pages\ListDistributors;
use App\Filament\Resources\Distributors\Pages\CreateDistributor;
use App\Filament\Resources\Distributors\Schemas\DistributorForm;
use App\Filament\Resources\Distributors\Tables\DistributorsTable;
use App\Filament\Resources\Distributors\Schemas\DistributorInfolist;

class DistributorResource extends Resource
{
    protected static ?string $model = Distributor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Truck;

    protected static ?string $recordTitleAttribute = 'Distributor';

    public static function form(Schema $schema): Schema
    {
        return DistributorForm::configure($schema)
            ->components([
                ...($schema->getComponents() ?? []),
                Map::make('location')
                    ->label('Location')
                    ->columnSpanFull()
                    ->defaultLocation(latitude: 40.4168, longitude: -3.7038)
                    ->draggable(true)
                    ->clickable(true)
                    ->zoom(15)
                    ->minZoom(0)
                    ->maxZoom(28)
                    ->tilesUrl("https://tile.openstreetmap.de/{z}/{x}/{y}.png")
                    ->detectRetina(true)
                    ->afterStateUpdated(function (Set $set, ?array $state): void {
                        $set('latitude', $state['lat']);
                        $set('longitude', $state['lng']);
                    })
                    ->afterStateHydrated(function ($state, $record, Set $set): void {
                        if (! $record) {
                            return;
                        }

                        $set('location', [
                            'lat' => $record->latitude,
                            'lng' => $record->longitude,
                        ]);
                    })
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DistributorInfolist::configure($schema)
        ->components([
            ...($schema->getComponents() ?? []),

            TextEntry::make('google_maps')
                ->label('Google Maps')
                ->state(function ($record) {
                    if (! $record->latitude || ! $record->longitude) {
                        return 'Lokasi belum tersedia';
                    }

                    return 'Lihat di Google Maps';
                })
                ->url(function ($record) {
                    if (! $record->latitude || ! $record->longitude) {
                        return null;
                    }

                    return "https://www.google.com/maps?q={$record->latitude},{$record->longitude}";
                })
                ->openUrlInNewTab()
                ->color('primary')
                ->visible(fn ($record) => $record->latitude && $record->longitude),
        ]);
    }

    public static function table(Table $table): Table
    {
        return DistributorsTable::configure($table);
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
            'index' => ListDistributors::route('/'),
            'create' => CreateDistributor::route('/create'),
            'view' => ViewDistributor::route('/{record}'),
            'edit' => EditDistributor::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\ServicePrices;

use App\Filament\Resources\ServicePrices\Pages\CreateServicePrice;
use App\Filament\Resources\ServicePrices\Pages\EditServicePrice;
use App\Filament\Resources\ServicePrices\Pages\ListServicePrices;
use App\Models\Service;
use App\Models\ServicePrice;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class ServicePriceResource extends Resource
{
    use Translatable;

    protected static ?string $model = ServicePrice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $modelLabel = 'narx';

    protected static ?string $pluralModelLabel = 'Xizmat narxlari';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_id')->label('Xizmat')->options(fn (): array => self::services())->required(),
            TextInput::make('heading')->label('Jadval ichidagi sarlavha')->maxLength(500)
                ->helperText('Ketma-ket turgan, sarlavhasi bir xil narxlar bitta guruhda chiqadi.'),
            TextInput::make('name')->label('Xizmat turi')->required()->maxLength(1000)->columnSpanFull(),
            TextInput::make('unit')->label("O'lchov birligi")->maxLength(255)->columnSpanFull(),
            TextInput::make('amount')->label('Narxi')->numeric()->minValue(0)->maxValue(999999999999)->required()
                ->helperText('Barcha tillar uchun bitta.'),
            Select::make('currency')->label('Valyuta')->options(ServicePrice::CURRENCIES)->default('UZS')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Xizmat turi')->searchable()->wrap(),
                TextColumn::make('unit')->label("O'lchov birligi")->wrap(),
                TextColumn::make('amount')->label('Narxi')->numeric(maxDecimalPlaces: 2),
                TextColumn::make('currency')->label('Valyuta'),
                TextColumn::make('service.title')->label('Xizmat')->wrap(),
            ])
            ->filters([SelectFilter::make('service_id')->label('Xizmat')->options(fn (): array => self::services())])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    /** @return array<int, string> */
    private static function services(): array
    {
        return Service::orderBy('sort')->get()->pluck('title', 'id')->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServicePrices::route('/'),
            'create' => CreateServicePrice::route('/create'),
            'edit' => EditServicePrice::route('/{record}/edit'),
        ];
    }
}

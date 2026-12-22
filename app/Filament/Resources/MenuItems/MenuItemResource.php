<?php

namespace App\Filament\Resources\MenuItems;

use App\Enums\MenuLocation;
use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Filament\Resources\MenuItems\Pages\ListMenuItems;
use App\Models\MenuItem;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class MenuItemResource extends Resource
{
    use Translatable;

    protected static ?string $model = MenuItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3;

    protected static ?string $modelLabel = 'menyu bandi';

    protected static ?string $pluralModelLabel = 'Menyu';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')->label('Nomi')->required()->maxLength(255),
            TextInput::make('url')->label('Havola')->required()->default('#')->maxLength(255)
                ->regex(MenuItem::URL_PATTERN)
                ->helperText("Ichki sahifa: /slug (til o'zi qo'shiladi). Tashqi: https://..."),
            Select::make('location')->label('Joylashuvi')->options(MenuLocation::class)
                ->default(MenuLocation::Main)->required()->live()
                ->afterStateUpdated(fn (callable $set) => $set('parent_id', null)),
            // Menyu ikki darajali: faqat ildiz bandlar ota bo'la oladi.
            Select::make('parent_id')->label('Yuqori band')
                ->relationship('parent', 'url', fn (Builder $query, callable $get, ?MenuItem $record) => $query
                    ->whereNull('parent_id')
                    ->where('location', $get('location'))
                    ->when($record, fn (Builder $query) => $query->whereKeyNot($record->getKey())))
                ->getOptionLabelFromRecordUsing(fn (MenuItem $record) => $record->label)
                ->disabled(fn (?MenuItem $record) => $record?->children()->exists() ?? false)
                ->preload(),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')->label('Nomi')->searchable(),
                TextColumn::make('parent.label')->label('Yuqori band'),
                TextColumn::make('location')->label('Joylashuvi')->badge(),
                TextColumn::make('url')->label('Havola')->limit(50),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->filters([SelectFilter::make('location')->label('Joylashuvi')->options(MenuLocation::class)])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenuItems::route('/'),
            'create' => CreateMenuItem::route('/create'),
            'edit' => EditMenuItem::route('/{record}/edit'),
        ];
    }
}

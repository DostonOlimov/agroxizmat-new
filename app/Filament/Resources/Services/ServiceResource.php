<?php

namespace App\Filament\Resources\Services;

use App\Filament\Forms\ContentFields;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Models\DocumentSection;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class ServiceResource extends Resource
{
    use Translatable;

    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $modelLabel = 'xizmat';

    protected static ?string $pluralModelLabel = 'Xizmatlar';

    protected static ?int $navigationSort = 9;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            ContentFields::title(),
            ContentFields::slug(),
            Textarea::make('summary')->label('Qisqa tavsif')->maxLength(1000)->columnSpanFull(),
            Textarea::make('price_note')->label('Narxlar ustidagi izoh')->maxLength(1000)->columnSpanFull(),
            ContentFields::content(),
            Select::make('document_section_id')->label("Hujjatlari turgan bo'lim")->relationship('documentSection')
                ->getOptionLabelFromRecordUsing(fn (DocumentSection $record): string => $record->title)
                ->helperText("Shu bo'limdagi hujjatlar xizmat sahifasida ko'rinadi."),
            Select::make('norms_section_id')->label("Me'yoriy hujjatlar bo'limi")->relationship('normsSection')
                ->getOptionLabelFromRecordUsing(fn (DocumentSection $record): string => $record->title),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Nomi')->searchable()->wrap(),
                TextColumn::make('prices_count')->label('Narxlar')->counts('prices'),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}

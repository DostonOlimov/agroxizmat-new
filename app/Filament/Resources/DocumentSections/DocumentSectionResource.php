<?php

namespace App\Filament\Resources\DocumentSections;

use App\Enums\DocumentGroup;
use App\Filament\Forms\ContentFields;
use App\Filament\Resources\DocumentSections\Pages\CreateDocumentSection;
use App\Filament\Resources\DocumentSections\Pages\EditDocumentSection;
use App\Filament\Resources\DocumentSections\Pages\ListDocumentSections;
use App\Models\DocumentSection;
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
use Illuminate\Database\Eloquent\Model;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class DocumentSectionResource extends Resource
{
    use Translatable;

    protected static ?string $model = DocumentSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $modelLabel = "hujjat bo'limi";

    protected static ?string $pluralModelLabel = "Hujjat bo'limlari";

    protected static ?int $navigationSort = 8;

    /** Hujjati bor bo'lim o'chirilmaydi, kerak bo'lsa saytdan yashiriladi. */
    public static function canDelete(Model $record): bool
    {
        return ! $record->documents()->exists();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            ContentFields::title(),
            ContentFields::slug(),
            Select::make('group')->label('Guruh')->options(DocumentGroup::class)->required(),
            Textarea::make('description')->label('Izoh')->maxLength(2000)->columnSpanFull(),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Nomi')->searchable()->wrap(),
                TextColumn::make('group')->label('Guruh'),
                TextColumn::make('documents_count')->label('Hujjatlar')->counts('documents'),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocumentSections::route('/'),
            'create' => CreateDocumentSection::route('/create'),
            'edit' => EditDocumentSection::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\CreateDocument;
use App\Filament\Resources\Documents\Pages\EditDocument;
use App\Filament\Resources\Documents\Pages\ListDocuments;
use App\Models\Document;
use App\Models\DocumentSection;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class DocumentResource extends Resource
{
    use Translatable;

    protected static ?string $model = Document::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $modelLabel = 'hujjat';

    protected static ?string $pluralModelLabel = 'Hujjatlar';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Nomi')->required()->maxLength(1000)->columnSpanFull(),
            Select::make('document_section_id')->label("Bo'lim")->options(fn (): array => self::sections())->required()->searchable(),
            TextInput::make('url')->label('Havola (masalan, lex.uz)')->url()->rule('starts_with:http://,https://')->maxLength(1000)
                ->helperText("Fayl yuklansa, saytda fayl ko'rsatiladi. Har bir til uchun alohida havola berish mumkin."),
            SpatieMediaLibraryFileUpload::make('file')->label('Fayl')->collection('file')
                ->acceptedFileTypes(Document::FILE_TYPES)->rule('extensions:'.implode(',', Document::EXTENSIONS))->maxSize(10240)
                ->helperText('PDF, Word, Excel yoki skaner rasmi (JPG, PNG), 10 MB gacha.')->columnSpanFull(),
            Textarea::make('description')->label('Izoh yoki shartlar')->maxLength(5000)->rows(4)->columnSpanFull()
                // Boshqa tilda to'ldirilgan bo'lsa ($record orqali) qayta so'ralmaydi.
                ->required(fn (Get $get, ?Document $record): bool => blank($get('file')) && blank($get('url')) && blank($record?->url) && blank($record?->description))
                ->validationMessages(['required' => 'Fayl, havola yoki izohdan kamida bittasini kiriting.']),
            DatePicker::make('issued_on')->label('Hujjat sanasi'),
            DatePicker::make('closes_on')->label('Muddati')->helperText("Tender, vakansiya va guvohnomalar uchun: shu kundan keyin arxivga o'tadi."),
            Toggle::make('is_published')->label('Chop etilgan')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Nomi')->searchable()->wrap(),
                TextColumn::make('section.title')->label("Bo'lim")->wrap(),
                TextColumn::make('closes_on')->label('Muddati')->date('d.m.Y'),
                IconColumn::make('is_published')->label('Chop etilgan')->boolean(),
            ])
            ->filters([SelectFilter::make('document_section_id')->label("Bo'lim")->options(fn (): array => self::sections())])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    /** @return array<int, string> */
    private static function sections(): array
    {
        return DocumentSection::orderBy('sort')->get()->pluck('title', 'id')->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocuments::route('/'),
            'create' => CreateDocument::route('/create'),
            'edit' => EditDocument::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Slides;

use App\Filament\Resources\Slides\Pages\CreateSlide;
use App\Filament\Resources\Slides\Pages\EditSlide;
use App\Filament\Resources\Slides\Pages\ListSlides;
use App\Models\MenuItem;
use App\Models\Post;
use App\Models\Slide;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class SlideResource extends Resource
{
    use Translatable;

    protected static ?string $model = Slide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartBar;

    protected static ?string $modelLabel = 'slayd';

    protected static ?string $pluralModelLabel = 'Bosh sahifa slaydlari';

    protected static ?int $navigationSort = 13;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            SpatieMediaLibraryFileUpload::make('image')->label('Rasm')->collection('image')->image()->required()
                ->acceptedFileTypes(Post::IMAGE_TYPES)->maxSize(10240)
                ->helperText('Yotiq rasm, eni kamida 1600 piksel. JPG, PNG yoki WebP, 10 MB gacha.')->columnSpanFull(),
            TextInput::make('title')->label('Yozuv')->maxLength(300)->helperText("Bo'sh qoldirilsa, faqat rasm ko'rinadi."),
            TextInput::make('url')->label('Havola')->maxLength(500)->regex(MenuItem::URL_PATTERN)
                ->helperText("/news yoki https://... ko'rinishida. Ixtiyoriy."),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->label('Rasm')->collection('image')->conversion('wide'),
                TextColumn::make('title')->label('Yozuv')->placeholder('—')->wrap(),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSlides::route('/'),
            'create' => CreateSlide::route('/create'),
            'edit' => EditSlide::route('/{record}/edit'),
        ];
    }
}

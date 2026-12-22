<?php

namespace App\Filament\Resources\Videos;

use App\Filament\Resources\Videos\Pages\CreateVideo;
use App\Filament\Resources\Videos\Pages\EditVideo;
use App\Filament\Resources\Videos\Pages\ListVideos;
use App\Models\Post;
use App\Models\Video;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class VideoResource extends Resource
{
    use Translatable;

    protected static ?string $model = Video::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedVideoCamera;

    protected static ?string $modelLabel = 'video';

    protected static ?string $pluralModelLabel = 'Videolar';

    protected static ?int $navigationSort = 12;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Nomi')->required()->maxLength(500)->columnSpanFull(),
            TextInput::make('url')->label('YouTube havolasi')->required()->maxLength(255)->regex(Video::URL_PATTERN)
                ->validationMessages(['regex' => "https://www.youtube.com/watch?v=... yoki https://youtu.be/... ko'rinishida kiriting."])->columnSpanFull(),
            SpatieMediaLibraryFileUpload::make('cover')->label('Muqova')->collection('cover')->image()
                ->acceptedFileTypes(Post::IMAGE_TYPES)->maxSize(10240)->columnSpanFull(),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Nomi')->searchable()->wrap(),
                TextColumn::make('url')->label('Havola'),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVideos::route('/'),
            'create' => CreateVideo::route('/create'),
            'edit' => EditVideo::route('/{record}/edit'),
        ];
    }
}

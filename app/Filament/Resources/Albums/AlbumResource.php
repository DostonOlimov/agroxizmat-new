<?php

namespace App\Filament\Resources\Albums;

use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\Albums\Pages\EditAlbum;
use App\Filament\Resources\Albums\Pages\ListAlbums;
use App\Models\Album;
use App\Models\Post;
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

class AlbumResource extends Resource
{
    use Translatable;

    protected static ?string $model = Album::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $modelLabel = 'albom';

    protected static ?string $pluralModelLabel = 'Fotoalbomlar';

    protected static ?int $navigationSort = 11;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Nomi')->required()->maxLength(500)->columnSpanFull(),
            SpatieMediaLibraryFileUpload::make('photos')->label('Rasmlar')->collection('photos')->image()
                ->acceptedFileTypes(Post::IMAGE_TYPES)->maxSize(10240)->multiple()->reorderable()->panelLayout('grid')
                ->helperText('JPG, PNG yoki WebP, har biri 10 MB gacha.')->columnSpanFull(),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Nomi')->searchable()->wrap(),
                TextColumn::make('media_count')->label('Rasmlar')->counts('media'),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAlbums::route('/'),
            'create' => CreateAlbum::route('/create'),
            'edit' => EditAlbum::route('/{record}/edit'),
        ];
    }
}

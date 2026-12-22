<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Forms\ContentFields;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class PostResource extends Resource
{
    use Translatable;

    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $modelLabel = 'yangilik';

    protected static ?string $pluralModelLabel = 'Yangiliklar';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            ContentFields::title(),
            ContentFields::slug(),
            Select::make('category_id')->label('Kategoriya')->relationship('category', 'slug')
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)->preload(),
            ContentFields::content(),
            SpatieMediaLibraryFileUpload::make('cover')->label('Muqova rasmi')->collection('cover')
                ->image()->acceptedFileTypes(Post::IMAGE_TYPES)->maxSize(5120)->columnSpanFull(),
            ContentFields::publishedAt(),
            ContentFields::isPublished(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Sarlavha')->limit(80)->searchable(),
                TextColumn::make('category.name')->label('Kategoriya'),
                IconColumn::make('is_published')->label('Chop etilgan')->boolean(),
                TextColumn::make('published_at')->label('Sana')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}

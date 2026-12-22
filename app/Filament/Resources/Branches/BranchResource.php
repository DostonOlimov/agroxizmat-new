<?php

namespace App\Filament\Resources\Branches;

use App\Enums\Region;
use App\Filament\Resources\Branches\Pages\CreateBranch;
use App\Filament\Resources\Branches\Pages\EditBranch;
use App\Filament\Resources\Branches\Pages\ListBranches;
use App\Models\Branch;
use App\Models\Post;
use App\Rules\UniqueContentSlug;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class BranchResource extends Resource
{
    use Translatable;

    protected static ?string $model = Branch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $modelLabel = 'filial';

    protected static ?string $pluralModelLabel = 'Filiallar';

    protected static ?int $navigationSort = 6;

    /** Xodimi bor filial o'chirilmaydi, kerak bo'lsa saytdan yashiriladi. */
    public static function canDelete(Model $record): bool
    {
        return ! $record->employees()->exists();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nomi')->required()->maxLength(255),
            Select::make('region')->label('Xaritadagi hudud')->options(Region::class)->required()->unique(ignoreRecord: true),
            TextInput::make('slug')->label('Slug (URL manzili)')->required()->maxLength(255)
                ->rule(fn (?Model $record) => new UniqueContentSlug($record)),
            TextInput::make('address')->label('Manzil')->maxLength(255),
            TextInput::make('phone')->label('Telefon')->tel()->maxLength(30),
            TextInput::make('email')->label('Email')->email()->maxLength(255),
            TextInput::make('working_hours')->label('Ish tartibi')->maxLength(255),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true)->inline(false),
            TextInput::make('latitude')->label('Kenglik (latitude)')->numeric()->minValue(37)->maxValue(46)->requiredWith('longitude'),
            TextInput::make('longitude')->label('Uzunlik (longitude)')->numeric()->minValue(55)->maxValue(74)->requiredWith('latitude'),
            SpatieMediaLibraryFileUpload::make('building')->label('Bino rasmi')->collection('building')
                ->image()->acceptedFileTypes(Post::IMAGE_TYPES)->maxSize(5120)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nomi')->searchable(),
                TextColumn::make('region')->label('Hudud'),
                TextColumn::make('phone')->label('Telefon'),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBranches::route('/'),
            'create' => CreateBranch::route('/create'),
            'edit' => EditBranch::route('/{record}/edit'),
        ];
    }
}

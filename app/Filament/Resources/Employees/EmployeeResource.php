<?php

namespace App\Filament\Resources\Employees;

use App\Filament\Resources\Employees\Pages\CreateEmployee;
use App\Filament\Resources\Employees\Pages\EditEmployee;
use App\Filament\Resources\Employees\Pages\ListEmployees;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Post;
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
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

class EmployeeResource extends Resource
{
    use Translatable;

    protected static ?string $model = Employee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $modelLabel = 'xodim';

    protected static ?string $pluralModelLabel = 'Rahbar va xodimlar';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('F.I.Sh.')->required()->maxLength(255),
            TextInput::make('position')->label('Lavozimi')->required()->maxLength(255),
            Select::make('branch_id')->label('Filial')->placeholder('Markaz')
                ->relationship('branch', 'slug')
                ->getOptionLabelFromRecordUsing(fn (Branch $record) => $record->name)->preload(),
            Toggle::make('is_leader')->label('Markaz rahbariyatida')->default(true)->inline(false)
                ->helperText("O'chirilsa, \"Boshqarma va bo'limlar\" sahifasida chiqadi. Filial xodimlariga ta'sir qilmaydi."),
            TextInput::make('reception')->label('Qabul kunlari')->maxLength(255),
            TextInput::make('phone')->label('Telefon')->tel()->maxLength(30),
            TextInput::make('email')->label('Email')->email()->maxLength(255),
            TextInput::make('page_slug')->label('Tarjimai hol sahifasi (slug)')->maxLength(255)
                ->helperText('"Sahifalar" bo\'limidagi slug. Sahifa chop etilgan bo\'lsa, havola o\'zi chiqadi.'),
            Toggle::make('is_visible')->label("Ko'rinadi")->default(true)->inline(false),
            SpatieMediaLibraryFileUpload::make('photo')->label('Rasmi')->collection('photo')
                ->image()->acceptedFileTypes(Post::IMAGE_TYPES)->maxSize(5120)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('photo')->label('')->collection('photo')->conversion('card')->circular(),
                TextColumn::make('name')->label('F.I.Sh.')->searchable(),
                TextColumn::make('position')->label('Lavozimi'),
                TextColumn::make('branch.name')->label('Filial')->placeholder('Markaz'),
                IconColumn::make('is_visible')->label("Ko'rinadi")->boolean(),
            ])
            ->filters([TernaryFilter::make('is_leader')->label('Markaz rahbariyatida')])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmployees::route('/'),
            'create' => CreateEmployee::route('/create'),
            'edit' => EditEmployee::route('/{record}/edit'),
        ];
    }
}

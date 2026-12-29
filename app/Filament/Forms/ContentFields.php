<?php

namespace App\Filament\Forms;

use App\Models\Post;
use App\Rules\UniqueContentSlug;
use App\Support\UzbekLatin;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Sahifa va yangilik formalari uchun umumiy maydonlar. */
class ContentFields
{
    public static function title(): TextInput
    {
        return TextInput::make('title')
            ->label('Sarlavha')
            ->required()
            ->maxLength(500)
            ->live(onBlur: true)
            ->afterStateUpdated(function (?string $state, callable $get, callable $set, string $operation): void {
                if ($operation === 'create' && blank($get('slug'))) {
                    $set('slug', Str::limit(Str::slug(UzbekLatin::toAscii((string) $state)), 200, ''));
                }
            })
            ->columnSpanFull();
    }

    public static function slug(): TextInput
    {
        return TextInput::make('slug')
            ->label('Slug (URL manzili)')
            ->helperText('Barça tillar uçun bir xil. Çop etilgandan keyin özgartirmang.')
            ->required()
            ->maxLength(255)
            ->rule(fn (?Model $record) => new UniqueContentSlug($record));
    }

    public static function content(): RichEditor
    {
        return RichEditor::make('content')
            ->label('Matn')
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('content')
            ->fileAttachmentsVisibility('public')
            ->fileAttachmentsAcceptedFileTypes(Post::IMAGE_TYPES)
            ->fileAttachmentsMaxSize(5120)
            ->columnSpanFull();
    }

    public static function publishedAt(): DateTimePicker
    {
        return DateTimePicker::make('published_at')->label('Çop etiş vaqti')->default(now())->required();
    }

    public static function isPublished(): Toggle
    {
        return Toggle::make('is_published')->label('Çop etilgan');
    }
}

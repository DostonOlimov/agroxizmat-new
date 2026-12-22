<?php

namespace App\Filament\Resources\Messages;

use App\Enums\MessageStatus;
use App\Enums\MessageType;
use App\Enums\Role;
use App\Filament\Resources\Messages\Pages\EditMessage;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Models\Message;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static ?string $modelLabel = 'murojaat';

    protected static ?string $pluralModelLabel = 'Murojaatlar';

    protected static ?int $navigationSort = 0;

    /** Shaxsiy ma'lumotlar bor: kontent muharrirlari ko'ra olmaydi. */
    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(Role::Admin->value) ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Message::where('status', MessageStatus::New)->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Xabar')->columns(2)->columnSpanFull()->schema([
                TextEntry::make('number')->label('Raqami'),
                TextEntry::make('type')->label('Turi')->badge(),
                TextEntry::make('created_at')->label('Kelgan vaqti')->dateTime('d.m.Y H:i'),
                TextEntry::make('name')->label('F.I.Sh.'),
                TextEntry::make('phone')->label('Telefon')->placeholder('—'),
                TextEntry::make('email')->label('Email')->placeholder('—'),
                TextEntry::make('address')->label('Manzil')->placeholder('—'),
                TextEntry::make('attachment_name')->label('Biriktirilgan fayl')->placeholder('—'),
                TextEntry::make('subject')->label('Mavzu')->placeholder('—')->columnSpanFull(),
                TextEntry::make('body')->label('Matn')->extraAttributes(['style' => 'white-space: pre-wrap'])->columnSpanFull(),
            ]),
            Section::make("Ko'rib chiqish")->columnSpanFull()->schema([
                Select::make('status')->label('Holati')->options(MessageStatus::class)->required()->selectablePlaceholder(false),
                Textarea::make('note')->label('Ichki izoh')->rows(4)->maxLength(5000)
                    ->helperText("Faqat xodimlar ko'radi, fuqaroga yuborilmaydi."),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->label('Raqami'),
                TextColumn::make('type')->label('Turi')->badge(),
                TextColumn::make('name')->label('F.I.Sh.')->searchable(),
                TextColumn::make('subject')->label('Mavzu')->limit(50)->placeholder('—')->searchable(),
                TextColumn::make('status')->label('Holati')->badge(),
                TextColumn::make('created_at')->label('Kelgan vaqti')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Holati')->options(MessageStatus::class),
                SelectFilter::make('type')->label('Turi')->options(MessageType::class),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([EditAction::make()->label('Ochish')]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMessages::route('/'),
            'edit' => EditMessage::route('/{record}/edit'),
        ];
    }
}

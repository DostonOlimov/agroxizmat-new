<?php

namespace App\Filament\Resources\Messages\Pages;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class EditMessage extends EditRecord
{
    protected static string $resource = MessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download')
                ->label('Faylni yuklab olish')
                ->icon(Heroicon::ArrowDownTray)
                ->visible(fn (Message $record): bool => filled($record->attachment_path))
                ->action(fn (Message $record) => Storage::disk(Message::ATTACHMENT_DISK)
                    ->download($record->attachment_path, $record->attachment_name)),
        ];
    }
}

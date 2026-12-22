<?php

namespace App\Filament\Resources\DocumentSections\Pages;

use App\Filament\Resources\DocumentSections\DocumentSectionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;

class EditDocumentSection extends EditRecord
{
    use Translatable;

    protected static string $resource = DocumentSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [LocaleSwitcher::make(), DeleteAction::make()];
    }
}

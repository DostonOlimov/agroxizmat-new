<?php

namespace App\Filament\Resources\DocumentSections\Pages;

use App\Filament\Resources\DocumentSections\DocumentSectionResource;
use Filament\Resources\Pages\CreateRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\CreateRecord\Concerns\Translatable;

class CreateDocumentSection extends CreateRecord
{
    use Translatable;

    protected static string $resource = DocumentSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [LocaleSwitcher::make()];
    }
}

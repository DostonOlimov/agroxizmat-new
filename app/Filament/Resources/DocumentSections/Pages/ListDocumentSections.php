<?php

namespace App\Filament\Resources\DocumentSections\Pages;

use App\Filament\Resources\DocumentSections\DocumentSectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\ListRecords\Concerns\Translatable;

class ListDocumentSections extends ListRecords
{
    use Translatable;

    protected static string $resource = DocumentSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [LocaleSwitcher::make(), CreateAction::make()];
    }
}

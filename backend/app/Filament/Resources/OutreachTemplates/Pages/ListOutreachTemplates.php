<?php

namespace App\Filament\Resources\OutreachTemplates\Pages;

use App\Filament\Resources\OutreachTemplates\OutreachTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOutreachTemplates extends ListRecords
{
    protected static string $resource = OutreachTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}

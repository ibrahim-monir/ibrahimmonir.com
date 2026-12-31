<?php

namespace App\Filament\Resources\OutreachTemplates\Pages;

use App\Filament\Resources\OutreachTemplates\OutreachTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOutreachTemplate extends EditRecord
{
    protected static string $resource = OutreachTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}

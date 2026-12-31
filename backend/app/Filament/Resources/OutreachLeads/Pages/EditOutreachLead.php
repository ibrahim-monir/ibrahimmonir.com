<?php

namespace App\Filament\Resources\OutreachLeads\Pages;

use App\Filament\Resources\OutreachLeads\OutreachLeadResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOutreachLead extends EditRecord
{
    protected static string $resource = OutreachLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}

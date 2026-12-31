<?php

namespace App\Filament\Resources\OutreachSuppressions\Pages;

use App\Filament\Resources\OutreachSuppressions\OutreachSuppressionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOutreachSuppressions extends ListRecords
{
    protected static string $resource = OutreachSuppressionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}

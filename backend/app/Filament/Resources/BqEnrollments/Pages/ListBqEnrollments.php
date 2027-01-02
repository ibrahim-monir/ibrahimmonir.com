<?php

namespace App\Filament\Resources\BqEnrollments\Pages;

use App\Filament\Resources\BqEnrollments\BqEnrollmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBqEnrollments extends ListRecords
{
    protected static string $resource = BqEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

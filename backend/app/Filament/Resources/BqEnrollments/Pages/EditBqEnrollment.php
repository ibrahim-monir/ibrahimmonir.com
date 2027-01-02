<?php

namespace App\Filament\Resources\BqEnrollments\Pages;

use App\Filament\Resources\BqEnrollments\BqEnrollmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBqEnrollment extends EditRecord
{
    protected static string $resource = BqEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

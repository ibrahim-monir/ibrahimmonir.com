<?php

namespace App\Filament\Resources\BqTeachers\Pages;

use App\Filament\Resources\BqTeachers\BqTeacherResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBqTeacher extends EditRecord
{
    protected static string $resource = BqTeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

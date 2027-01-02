<?php

namespace App\Filament\Resources\BqCourses\Pages;

use App\Filament\Resources\BqCourses\BqCourseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBqCourse extends EditRecord
{
    protected static string $resource = BqCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

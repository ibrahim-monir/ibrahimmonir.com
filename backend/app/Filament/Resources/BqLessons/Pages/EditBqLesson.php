<?php

namespace App\Filament\Resources\BqLessons\Pages;

use App\Filament\Resources\BqLessons\BqLessonResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBqLesson extends EditRecord
{
    protected static string $resource = BqLessonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
